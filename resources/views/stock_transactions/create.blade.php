@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Catat Transaksi Stok Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('stock-transactions.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="product_id" class="form-label">Produk <span class="text-danger">*</span></label>
                            <select name="product_id"
                                    id="product_id"
                                    class="form-select @error('product_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} ({{ $product->sku }}) — Stok saat ini: {{ $product->stock }}
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label">Jenis Transaksi <span class="text-danger">*</span></label>
                                <select name="type"
                                        id="type"
                                        class="form-select @error('type') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="masuk" {{ old('type') === 'masuk' ? 'selected' : '' }}>Barang Masuk (+)</option>
                                    <option value="keluar" {{ old('type') === 'keluar' ? 'selected' : '' }}>Barang Keluar (-)</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="quantity" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <input type="number"
                                       name="quantity"
                                       id="quantity"
                                       min="1"
                                       class="form-control @error('quantity') is-invalid @enderror"
                                       value="{{ old('quantity', 1) }}"
                                       required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="transaction_date" class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                            <input type="date"
                                   name="transaction_date"
                                   id="transaction_date"
                                   class="form-control @error('transaction_date') is-invalid @enderror"
                                   value="{{ old('transaction_date', date('Y-m-d')) }}"
                                   required>
                            @error('transaction_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea name="notes"
                                      id="notes"
                                      rows="3"
                                      class="form-control @error('notes') is-invalid @enderror"
                                      placeholder="Contoh: Restock dari PT Maju Jaya / Penjualan harian (opsional)">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('stock-transactions.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection