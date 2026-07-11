<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $barang = Barang::with(['kategori', 'supplier'])
            ->when($search, fn($q) => $q->where(function ($inner) use ($search) {
                $inner->where('nama_barang', 'like', "%{$search}%")
                      ->orWhereRaw("CONCAT('itm', LPAD(id_barang, 3, '0')) LIKE ?", ["%{$search}%"])
                      ->orWhereHas('kategori', fn($q2) => $q2->where('nama_kategori', 'like', "%{$search}%"))
                      ->orWhereHas('supplier', fn($q2) => $q2->where('nama_supplier', 'like', "%{$search}%"));
            }))
            ->paginate(10)->withQueryString();

        $kategori = Kategori::orderBy('nama_kategori')->get();
        $supplier = Supplier::orderBy('nama_supplier')->get();

        return view('barang.index', compact('barang', 'kategori', 'supplier', 'search'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_barang' => 'required|string|max:50',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'id_supplier' => 'required|exists:supplier,id_supplier',
            'stok'        => 'required|integer|min:0',
            'min_stok'    => 'required|integer|min:0',
            'harga'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        $nama = trim($validated['nama_barang']);
        if (Barang::where('nama_barang', $nama)->whereNull('deleted_at')->exists()) {
            return redirect()->back()
                ->withErrors(['nama_barang' => 'An item with this name already exists.'])
                ->withInput();
        }

        $barang = Barang::create([
            'nama_barang' => $nama,
            'id_kategori' => $validated['id_kategori'],
            'id_supplier' => $validated['id_supplier'],
            'stok'        => $validated['stok'],
            'min_stok'    => $validated['min_stok'],
            'harga'       => $validated['harga'],
        ]);

        ActivityLog::log('create', 'Added item: ' . $barang->nama_barang, $barang->id_kategori, $barang->formatted_id);

        return redirect()->route('barang.index')->with('success', 'Item added successfully.');
    }

    public function update(Request $request, Barang $barang)
    {
        $validator = Validator::make($request->all(), [
            'nama_barang' => 'required|string|max:50',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'id_supplier' => 'required|exists:supplier,id_supplier',
            'min_stok'    => 'required|integer|min:0',
            'harga'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        $nama = trim($validated['nama_barang']);
        $exists = Barang::where('nama_barang', $nama)
            ->whereNull('deleted_at')
            ->where('id_barang', '!=', $barang->id_barang)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withErrors(['nama_barang' => 'Another item with this name already exists.'])
                ->withInput();
        }

        $barang->fill([
            'nama_barang' => $nama,
            'id_kategori' => $validated['id_kategori'],
            'id_supplier' => $validated['id_supplier'],
            'min_stok'    => $validated['min_stok'],
            'harga'       => $validated['harga'],
        ]);

        if (!$barang->isDirty()) {
            return redirect()->route('barang.index');
        }

        $barang->save();

        ActivityLog::log('update', 'Updated item: ' . $barang->nama_barang, $barang->id_kategori, $barang->formatted_id);

        return redirect()->route('barang.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(Barang $barang)
    {
        $nama = $barang->nama_barang;
        $idKategori = $barang->id_kategori;
        $formattedId = $barang->formatted_id;

        $barang->delete();

        ActivityLog::log('delete', 'Deleted item: ' . $nama, $idKategori, $formattedId);

        return redirect()->route('barang.index')->with('success', 'Item deleted successfully.');
    }
}
