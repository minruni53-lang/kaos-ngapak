@extends('layouts.admin')
@section('title', 'Tambah produk')

@section('content')
<div class="head">
    <h1>Tambah produk</h1>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.products._form')
</form>
@endsection