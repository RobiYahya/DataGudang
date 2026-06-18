<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $supplier = Supplier::when($search, fn($q) => $q->where('nama_supplier', 'like', "%{$search}%")
                                                         ->orWhere('kontak', 'like', "%{$search}%")
                                                         ->orWhere('email', 'like', "%{$search}%"))
            ->paginate(10)->withQueryString();
        return view('supplier.index', compact('supplier', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:50',
            'divisi'        => 'nullable|string|max:50',
            'kontak'        => 'nullable|string|max:50',
            'no_telp'       => 'required|digits_between:10,13',
            'email'         => 'nullable|email|max:50',
            'alamat'        => 'nullable|string|max:250',
        ], [
            'no_telp.required'       => 'Nomor telepon wajib diisi.',
            'no_telp.digits_between' => 'Nomor telepon harus terdiri dari 10–13 angka saja.',
        ]);

        $supplier = Supplier::create([
            'nama_supplier' => $request->nama_supplier,
            'divisi'        => $request->divisi,
            'kontak'        => $request->kontak,
            'no_telp'       => $request->no_telp,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
        ]);

        ActivityLog::log('create', 'Added supplier: ' . $supplier->nama_supplier);

        return redirect()->route('supplier.index')->with('success', 'Supplier added successfully');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:50',
            'divisi'        => 'nullable|string|max:50',
            'kontak'        => 'nullable|string|max:50',
            'no_telp'       => 'required|digits_between:10,13',
            'email'         => 'nullable|email|max:50',
            'alamat'        => 'nullable|string|max:250',
        ], [
            'no_telp.required'       => 'Nomor telepon wajib diisi.',
            'no_telp.digits_between' => 'Nomor telepon harus terdiri dari 10–13 angka saja.',
        ]);

        $supplier->update([
            'nama_supplier' => $request->nama_supplier,
            'divisi'        => $request->divisi,
            'kontak'        => $request->kontak,
            'no_telp'       => $request->no_telp,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
        ]);

        ActivityLog::log('update', 'Updated supplier: ' . $supplier->nama_supplier);

        return redirect()->route('supplier.index')->with('success', 'Supplier updated successfully');
    }

    public function destroy(Supplier $supplier)
    {
        $nama = $supplier->nama_supplier;
        $supplier->delete();

        ActivityLog::log('delete', 'Deleted supplier: ' . $nama);

        return redirect()->route('supplier.index')->with('success', 'Supplier deleted successfully');
    }
}
