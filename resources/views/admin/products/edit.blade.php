@extends('layouts.admin')
@section('title', 'Ubah produk')

@section('content')
<div class="head">
    <h1>Ubah produk</h1>
</div>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.products._form')
</form>
@endsection