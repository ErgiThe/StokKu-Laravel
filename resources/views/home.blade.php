@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
        
        @if (session('status'))
        <div class="card mb-2">
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
        </div>
        @endif
            

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="mb-0">Stok Produk</h3>
                    <small class="text-muted">Daftar stok produk hari ini</small>
                </div>
                <!-- <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
                    + Tambah Supplier
                </a> -->
            </div>
            
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $index => $product)
                                    <tr>
                                        <td class='fw-semibold'>{{ $product->name }}</td>
                                        <td>{{ $product->stock }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada data produk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>
@endsection
