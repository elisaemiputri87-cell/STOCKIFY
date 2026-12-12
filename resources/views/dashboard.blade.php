
@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

<div class="cards">

    <div class="card">
        <p>Total Barang</p>
        <h2>{{ $totalBarang }}</h2>
    </div>

    <div class="card">
        <p>Total Stok</p>
        <h2>{{ $totalStok }}</h2>
    </div>

    <div class="card">
        <p>Stok Menipis</p>
        <h2>{{ $stokMenipis }}</h2>
    </div>

    <div class="card">
        <p>Stok Habis</p>
        <h2>{{ $stokHabis }}</h2>
    </div>

</div>

<div class="card">
    <p>Total Transaksi</p>
    <h2>{{ $totalTransaksi }}</h2>
</div>

<br>

<div class="card">
    <h3>Daftar Barang dengan Stok Menipis</h3>
    <br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Sisa Stok</th>
                <th>Lokasi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($daftarStokMenipis as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td style="color:#d69b18; font-weight:bold;">
                        {{ $item->stok }}
                    </td>
                    <td>{{ $item->lokasi ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">
                        Tidak ada barang dengan stok menipis.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<br>

<div class="card">
    <h3>Daftar Barang dengan Stok Habis</h3>
    <br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Sisa Stok</th>
                <th>Lokasi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($daftarStokHabis as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td style="color:#dc3545; font-weight:bold;">
                        {{ $item->stok }}
                    </td>
                    <td>{{ $item->lokasi ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">
                        Tidak ada barang yang stoknya habis.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
