
@extends('layouts.app')

@section('title', 'Riwayat Stok')
@section('heading', 'Riwayat Stok')

@section('content')

<div class="card">
    <h3>Daftar Riwayat Stok Barang</h3>
    <br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($riwayat as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->barang->nama ?? '-' }}</td>
                    <td>{{ ucfirst($item->jenis) }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">
                        Belum ada riwayat stok.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
