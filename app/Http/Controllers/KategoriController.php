<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $kategori = Kategori::when($search, fn($q) => $q->where(function ($inner) use ($search) {
                $inner->where('nama_kategori', 'like', "%{$search}%")
                      ->orWhereRaw("CONCAT('cat', LPAD(id_kategori, 3, '0')) LIKE ?", ["%{$search}%"]);
            }))
            ->paginate(10)->withQueryString();
        return view('kategori.index', compact('kategori', 'search'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-zA-Z\s]+$/',
            ],
        ], [
            'nama_kategori.regex' => 'Category name may only contain letters.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        $namaKategori = ucwords(strtolower(trim($validated['nama_kategori'])));
        $exists = Kategori::whereRaw('LOWER(nama_kategori) = ?', [strtolower($namaKategori)])->exists();
        if ($exists) {
            return redirect()->back()
                ->withErrors(['nama_kategori' => 'This category already exists.'])
                ->withInput();
        }

        $kategori = Kategori::create(['nama_kategori' => $namaKategori]);

        ActivityLog::log('create', 'Added category: ' . $kategori->nama_kategori, $kategori->id_kategori);

        return redirect()->route('kategori.index')->with('success', 'Category added successfully.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-zA-Z\s]+$/',
            ],
        ], [
            'nama_kategori.regex' => 'Category name may only contain letters.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        $namaKategori = ucwords(strtolower(trim($validated['nama_kategori'])));
        $exists = Kategori::whereRaw('LOWER(nama_kategori) = ?', [strtolower($namaKategori)])
            ->where('id_kategori', '!=', $kategori->id_kategori)
            ->exists();
        if ($exists) {
            return redirect()->back()
                ->withErrors(['nama_kategori' => 'This category already exists.'])
                ->withInput();
        }

        $kategori->fill(['nama_kategori' => $namaKategori]);

        if (!$kategori->isDirty()) {
            return redirect()->route('kategori.index');
        }

        $kategori->save();

        ActivityLog::log('update', 'Updated category: ' . $kategori->nama_kategori, $kategori->id_kategori);

        return redirect()->route('kategori.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Kategori $kategori)
    {
        $count = $kategori->barang()->count();
        if ($count > 0) {
            return redirect()->route('kategori.index')
                ->with('error', "Cannot delete category, {$count} item still use this category.");
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        ActivityLog::log('delete', 'Deleted category: ' . $nama);

        return redirect()->route('kategori.index')->with('success', 'Category deleted successfully.');
    }
}
