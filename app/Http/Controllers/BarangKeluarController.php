<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Services\StockTransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BarangKeluarController extends Controller
{
    public function __construct(
        private StockTransactionService $service
    ) {}

    public function index(Request $request)
    {
        $search  = $request->input('search', '');
        $tanggal = $request->input('tanggal', '');
        $barangKeluar = BarangKeluar::with(['barang', 'user'])
            ->when($search, fn($q) => $q->where(function ($inner) use ($search) {
                $inner->where('deskripsi', 'like', "%{$search}%")
                      ->orWhereRaw("CONCAT('OUT', LPAD(id_keluar, 3, '0')) LIKE ?", ["%{$search}%"])
                      ->orWhereHas('barang', fn($q2) => $q2->withTrashed()->where('nama_barang', 'like', "%{$search}%"))
                      ->orWhereHas('barang', fn($q2) => $q2->withTrashed()->whereRaw("CONCAT('itm', LPAD(id_barang, 3, '0')) LIKE ?", ["%{$search}%"]));
            }))
            ->when($tanggal, fn($q) => $q->whereDate('tanggal', $tanggal))
            ->latest()->paginate(10)->withQueryString();

        $barang = Barang::withTrashed()->select('id_barang', 'nama_barang', 'stok', 'deleted_at')->get();
        return view('barang_keluar.index', compact('barangKeluar', 'barang', 'search', 'tanggal'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_barang' => [
                'required',
                Rule::exists('barang', 'id_barang')->whereNull('deleted_at'),
            ],
            'jumlah'    => 'required|integer|min:1|max:4294967295',
            'tanggal'   => 'required|date',
            'deskripsi' => 'required|string|max:255',
        ], [
            'jumlah.min' => "Value can't be negative or zero.",
            'jumlah.max' => 'Quantity is too large.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $this->service->store($request);
            return redirect()->route('barang_keluar.index')->with('success', 'Outgoing stock recorded successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()
                ->with('error', 'Failed to save record. Please check your input and try again.')
                ->withInput();
        } catch (\Exception $e) {
            $msg = str_contains($e->getMessage(), 'Insufficient stock')
                ? 'Cannot dispatch items exceeding available stock.'
                : 'An unexpected error occurred. Please try again.';
            return redirect()->back()->with('error', $msg)->withInput();
        }
    }

    public function update(Request $request, BarangKeluar $barangKeluar)
    {
        $validator = Validator::make($request->all(), [
            'id_barang' => [
                'required',
                Rule::exists('barang', 'id_barang')->where(function ($query) use ($barangKeluar, $request) {
                    if ((int) $request->id_barang === (int) $barangKeluar->id_barang) {
                        return $query;
                    }
                    return $query->whereNull('deleted_at');
                }),
            ],
            'jumlah'    => 'required|integer|min:1|max:4294967295',
            'tanggal'   => 'required|date',
            'deskripsi' => 'required|string|max:255',
        ], [
            'jumlah.min' => "Value can't be negative or zero.",
            'jumlah.max' => 'Quantity is too large.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        try {
            // Skip update if nothing changed
            if ((int) $barangKeluar->id_barang === (int) $validated['id_barang']
                && (int) $barangKeluar->jumlah   === (int) $validated['jumlah']
                && $barangKeluar->deskripsi       === $validated['deskripsi']) {
                return redirect()->route('barang_keluar.index');
            }
            $this->service->update($validated, $barangKeluar);
            return redirect()->route('barang_keluar.index')->with('success', 'Outgoing stock updated successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()
                ->with('error', 'Failed to update record. Please check your input and try again.')
                ->withInput();
        } catch (\Exception $e) {
            $msg = str_contains($e->getMessage(), 'Insufficient stock')
                ? 'Cannot dispatch items exceeding available stock.'
                : 'An unexpected error occurred. Please try again.';
            return redirect()->back()->with('error', $msg)->withInput();
        }
    }

    public function destroy(BarangKeluar $barangKeluar)
    {
        try {
            $this->service->destroy($barangKeluar);
            return redirect()->route('barang_keluar.index')->with('success', 'Outgoing stock record deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An unexpected error occurred. Please try again.');
        }
    }
}
