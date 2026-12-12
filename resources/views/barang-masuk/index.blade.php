
@extends('layouts.app')

@section('title', 'Barang Masuk')
@section('heading', 'Barang Masuk')

@section('content')

<div class="card form-card">
    <h3>Tambah Stok Barang</h3>
    <br>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="success" style="background:#ffe0e0; color:#a00000;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="success" style="background:#ffe0e0; color:#a00000;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if($barang->isEmpty())
        <p>Belum ada data barang. Tambahkan barang terlebih dahulu.</p>
    @else
        <form action="{{ route('barang-masuk.store') }}" method="POST">
            @csrf

            <label>Pilih Barang</label>
            <select name="barang_id" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barang as $item)
                    <option value="{{ $item->id }}"
                        {{ old('barang_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama }} (Stok: {{ $item->stok }})
                    </option>
                @endforeach
            </select>

            <br><br>

            <label>Jumlah Barang Masuk</label>
            <input
                type="number"
                name="jumlah"
                min="1"
                value="{{ old('jumlah') }}"
                placeholder="Masukkan jumlah barang"
                required
            >

            <br><br>

            <label>Keterangan</label>
            <input
                type="text"
                name="keterangan"
                value="{{ old('keterangan') }}"
                placeholder="Contoh: Pembelian dari pemasok"
            >

            <br><br>

            <button type="submit">Simpan Barang Masuk</button>
        </form>
    @endif
</div>

@endsection
