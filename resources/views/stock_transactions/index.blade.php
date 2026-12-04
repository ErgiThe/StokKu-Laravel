@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Transaksi Stok</h3>
            <small class="text-muted">Riwayat barang masuk dan keluar toko StokKu</small>
        </div>
        <a href="{{ route('stock-transactions.create') }}" class="btn btn-primary">
            + Catat Transaksi
        </a>
    </div>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th class="text-center">Jenis</th>
                            <th class="text-center">Jumlah</th>
                            <th>Dicatat Oleh</th>
                            <th>Catatan</th>
                            <th class="text-center" style="width: 16%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $transaction->product->name }}</div>
                                    <small class="text-muted">SKU: {{ $transaction->product->sku }}</small>
                                </td>
                                <td class="text-center">
                                    @if ($transaction->type === 'masuk')
                                        <span class="badge bg-success">Masuk</span>
                                    @else
                                        <span class="badge bg-danger">Keluar</span>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold">
                                    {{ $transaction->type === 'masuk' ? '+' : '-' }}{{ $transaction->quantity }}
                                </td>
                                <td>{{ $transaction->user->name }}</td>
                                <td>{{ $transaction->notes ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('stock-transactions.edit', $transaction->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('stock-transactions.destroy', $transaction->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok produk akan otomatis dikembalikan.')">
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
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada riwayat transaksi stok. Klik tombol <strong>+ Catat Transaksi</strong> untuk memulai.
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