<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * READ: menampilkan daftar nama supplier beserta jumlah produknya
     */
    public function index()
    {
        $suppliers = Supplier::withCount('products')->latest()->get();

        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * CREATE (form): menampilkan halaman form tambah supplier
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * CREATE (Simpan): validasi input dan simpan data supplier baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|min:3|max:255',
            'phone'    => 'required|numeric|digits_between:10,15',
            'address'  => 'nullable|string|max:500',
        ], [
            'name.required'         => 'Nama supplier wajib diisi.',
            'name.min'              => 'Nama supplier minimal 3 karakter.',
            'name.max'              => 'Nama supplier maksimal 255 karakter.',
            'phone.required'        => 'Nomor telepon wajib diisi.',
            'phone.numeric'         => 'Nomor telepon harus berupa angka.',
            'phone.digits_between'  => 'Nomor telepon harus antara 10 hingga 15 digit.',
            'address.max'           => 'Alamat maksimal 500 karakter.',

        ]);

        Supplier::create($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Data supplier '.$request->name. ' berhasil ditambahkan!');
    }

    /**
     * SHOW: diahlikan ke halaman utama karena detail sudah tampil di tabel
     */
    public function show(Supplier $supplier)
    {
        return redirect()->route('suppliers.index');
    }

    /**
     * UPDATE (Form): menampilkan halaman form  edit supplier
     */
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * UPDATE (Simpan): validasi input dan perbarui data supplier
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name'     => 'required|string|min:3|max:255',
            'phone'    => 'required|numeric|digits_between:10,15',
            'address'  => 'nullable|string|max:500',
        ], [
            'name.required'         => 'Nama supplier wajib diisi.',
            'name.min'              => 'Nama supplier minimal 3 karakter.',
            'name.max'              => 'Nama supplier maksimal 255 karakter.',
            'phone.required'        => 'Nomor telepon wajib diisi.',
            'phone.numeric'         => 'Nomor telepon harus berupa angka.',
            'phone.digits_between'  => 'Nomor telepon harus antara 10 hingga 15 digit.',
            'address.max'           => 'Alamat maksimal 500 karakter.',

        ]);

        $supplier->update($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Data supplier '.$request->name. ' berhasil diperbarui!');
    }

    /**
     * DELETE: menghapus data supplier
     */
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Data supplier '.$supplier->name. ' berhasil dihapus!');
    }
}
