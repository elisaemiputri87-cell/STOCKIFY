
@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('heading', 'Tambah Barang')

@section('content')

<div class="card form-card">

    <form action="{{ route('barang.store') }}" method="POST">
        @csrf

        <label>Nama Barang</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>

        <label>Harga Barang</label>
        <input type="number" name="harga" value="{{ old('harga') }}" min="0" required>

        <label>Jumlah Stok</label>
        <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required>

        <button type="submit" class="btn">Simpan Barang</button>

        <a href="{{ route('barang.index') }}" class="btn btn-danger">
            Kembali
        </a>
    </form>

</div>

@endsection
