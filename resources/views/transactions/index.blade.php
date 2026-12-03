@extends('layouts.app')

@section('title', 'Daftar Transaksi - StokKu')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Kelola Transaksi</h3>
            <small class="text-muted">Daftar Transaksi barang di toko StokKu</small>
        </div>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">
            + Tambah Transaksi
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>tipe</th>
                            <th class="text-center">jumlah barang</th>
                            <th>Tanggal</th>
                            <th>Catatan</th>
                            <th>pencatat</th>
                            <th class="text-center" style="width: 18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $transaction->product->name }}</td>
                                <td>{{ $transaction->type }}</td>
                                <td class="text-center">{{ $transaction->quantity }}</td>
                                <td>{{ $transaction->transaction_date }}</td>
                                
                                <!-- <td>
                                    <a href="{{ route('transactions.show', $transaction->id) }}"
                                       class="btn btn-sm btn-outline-info">
                                        lihat lebih detail
                                    </a>
                                </td> -->

                                <td>
                                    {{ $transaction->notes }}
                                </td>
                                
                                <td>{{ $transaction->user->name }}</td>

                                <td class="text-center">
                                    <a href="{{ route('transactions.edit', $transaction->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('transactions.destroy', $transaction->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data transaksi produk {{ $transaction->product->name }}? ')">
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
                                    Belum ada data transaksi. Klik tombol <strong>+ Tambah transaksi</strong> untuk menambahkan.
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