@extends('layouts.app')

@section('title', 'Daftar Supplier - StokKu')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Kelola Supplier</h3>
            <small class="text-muted">Daftar pemasok barang toko StokKu</small>
        </div>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
            + Tambah Supplier
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>Nama Supplier</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th class="text-center">Jumlah Produk</th>
                            <th class="text-center" style="width: 18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suppliers as $supplier)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $supplier->name }}</td>
                                <td>{{ $supplier->phone }}</td>
                                <td>{{ $supplier->address ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-info text-dark">
                                        {{ $supplier->products_count }} Produk
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus supplier {{ $supplier->name }}? Semua produk terkait juga akan terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data supplier. Klik tombol <strong>+ Tambah Supplier</strong> untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection