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
                      ->orWhere('alamat',         'like', "%{$search}%")
                      ->orWhereRaw("CONCAT('sup', LPAD(id_supplier, 3, '0')) LIKE ?", ["%{$search}%"]);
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

        $validated = $validator->validated();
        if (Supplier::where('nama_supplier', $validated['nama_supplier'])->exists()) {
            return redirect()->back()
                ->withErrors(['nama_supplier' => 'A supplier with this name already exists.'])
                ->withInput();
        }

        $supplier = Supplier::create($validated);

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

        $validated = $validator->validated();
        if (Supplier::where('nama_supplier', $validated['nama_supplier'])
            ->where('id_supplier', '!=', $supplier->id_supplier)->exists()) {
            return redirect()->back()
                ->withErrors(['nama_supplier' => 'A supplier with this name already exists.'])
                ->withInput();
        }

        $supplier->fill($validated);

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
