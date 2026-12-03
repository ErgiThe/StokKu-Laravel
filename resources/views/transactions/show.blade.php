@extends('layouts.app')

@section('title', 'produk {{$transaction->product->name}}')

@section('content')
<div class='container'>

    <a class='btn btn-danger'>kembali</a>

    <div class='card'>
        <div class='card-header'>
                <h1>Catatan Produk {{$transaction->product->name}}</h1>
            </div>
        </div>
        <p class='card-body'>{{$transaction->notes}}</p>
    </div>

</div>

@endsection