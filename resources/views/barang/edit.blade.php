
@extends('layouts.app')

@section('title', 'Edit Barang')
@section('heading', 'Edit Barang')

@section('content')

<div class="card form-card">

    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Barang</label>
        <input type="text" name="nama" value="{{ $barang->nama }}" required>

        <label>Harga Barang</label>
        <input type="number" name="harga" value="{{ $barang->harga }}" min="0" required>

        <label>Jumlah Stok</label>
        <input type="number" name="stok" value="{{ $barang->stok }}" min="0" required>

        <label>Lokasi Barang</label>
        <input type="text" name="lokasi"
            value="{{ old('lokasi', $barang->lokasi) }}"
            placeholder="Contoh: Rak A, Rak B, Lantai 2">

        <button type="submit" class="btn">Simpan Perubahan</button>

        <a href="{{ route('barang.index') }}" class="btn btn-danger">
            Kembali
        </a>
    </form>

</div>

@endsection
