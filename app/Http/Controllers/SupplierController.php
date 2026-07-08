<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $supplier = Supplier::when($search, fn($q) => $q->where(function ($inner) use ($search) {
                $inner->where('nama_supplier', 'like', "%{$search}%")
                      ->orWhere('divisi',        'like', "%{$search}%")
                      ->orWhere('kontak',         'like', "%{$search}%")
                      ->orWhere('email',          'like', "%{$search}%")
                      ->orWhere('no_telp',        'like', "%{$search}%")
                      ->orWhere('alamat',         'like', "%{$search}%");
            }))
            ->paginate(10)->withQueryString();
        return view('supplier.index', compact('supplier', 'search'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_supplier' => 'required|string|max:50',
            'divisi'        => 'required|string|max:50',
            'kontak'        => 'required|string|max:50',
            'no_telp'       => 'required|digits_between:10,13',
            'email'         => 'required|email|max:50',
            'alamat'        => 'required|string|max:250',
        ], [
            'no_telp.required'       => 'Phone number is required.',
            'no_telp.digits_between' => 'Phone number must be 10–13 digits only.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $supplier = Supplier::create([
            'nama_supplier' => $request->nama_supplier,
            'divisi'        => $request->divisi,
            'kontak'        => $request->kontak,
            'no_telp'       => $request->no_telp,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
        ]);

        ActivityLog::log('create', 'Added supplier: ' . $supplier->nama_supplier);

        return redirect()->route('supplier.index')->with('success', 'Supplier added successfully.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validator = Validator::make($request->all(), [
            'nama_supplier' => 'required|string|max:50',
            'divisi'        => 'required|string|max:50',
            'kontak'        => 'required|string|max:50',
            'no_telp'       => 'required|digits_between:10,13',
            'email'         => 'required|email|max:50',
            'alamat'        => 'required|string|max:250',
        ], [
            'no_telp.required'       => 'Phone number is required.',
            'no_telp.digits_between' => 'Phone number must be 10–13 digits only.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $supplier->fill([
            'nama_supplier' => $request->nama_supplier,
            'divisi'        => $request->divisi,
            'kontak'        => $request->kontak,
            'no_telp'       => $request->no_telp,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
        ]);

        if (!$supplier->isDirty()) {
            return redirect()->route('supplier.index');
        }

        $supplier->save();

        ActivityLog::log('update', 'Updated supplier: ' . $supplier->nama_supplier);

        return redirect()->route('supplier.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $count = $supplier->barang()->count();
        if ($count > 0) {
            return redirect()->route('supplier.index')
                ->with('error', "Cannot delete supplier, {$count} item still use this supplier.");
        }

        $nama = $supplier->nama_supplier;
        $supplier->delete();

        ActivityLog::log('delete', 'Deleted supplier: ' . $nama);

        return redirect()->route('supplier.index')->with('success', 'Supplier deleted successfully.');
    }
}
