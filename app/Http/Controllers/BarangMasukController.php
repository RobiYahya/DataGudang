<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Services\StockTransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BarangMasukController extends Controller
{
    public function __construct(
        private StockTransactionService $service
    ) {}

    public function index(Request $request)
    {
        $search  = $request->input('search', '');
        $tanggal = $request->input('tanggal', '');
        $barangMasuk = BarangMasuk::with('barang')
            ->when($search, fn($q) => $q->where('deskripsi', 'like', "%{$search}%")
                                        ->orWhereHas('barang', fn($q2) => $q2->withTrashed()->where('nama_barang', 'like', "%{$search}%")))
            ->when($tanggal, fn($q) => $q->whereDate('tanggal', $tanggal))
            ->latest()->paginate(10)->withQueryString();

        $barang = Barang::select('id_barang', 'nama_barang', 'stok')->get();
        return view('barang_masuk.index', compact('barangMasuk', 'barang', 'search', 'tanggal'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_barang' => [
                'required',
                Rule::exists('barang', 'id_barang')->whereNull('deleted_at'),
            ],
            'jumlah'    => 'required|integer|min:1',
            'tanggal'   => 'required|date',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $this->service->store($request);
            return redirect()->route('barang_masuk.index')->with('success', 'Incoming stock recorded successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()
                ->with('error', 'Failed to save record. Please check your input and try again.')
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $validator = Validator::make($request->all(), [
            'id_barang' => [
                'required',
                Rule::exists('barang', 'id_barang')->where(function ($query) use ($barangMasuk, $request) {
                    if ((int) $request->id_barang === (int) $barangMasuk->id_barang) {
                        return $query;
                    }
                    return $query->whereNull('deleted_at');
                }),
            ],
            'jumlah'    => 'required|integer|min:1',
            'tanggal'   => 'required|date',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $this->service->update($validator->validated(), $barangMasuk);
            return redirect()->route('barang_masuk.index')->with('success', 'Incoming stock updated successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()
                ->with('error', 'Failed to update record. Please check your input and try again.')
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        try {
            $this->service->destroy($barangMasuk);
            return redirect()->route('barang_masuk.index')->with('success', 'Incoming stock record deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
