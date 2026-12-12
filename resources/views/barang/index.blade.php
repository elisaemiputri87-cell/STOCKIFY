
@extends('layouts.app')

@section('title', 'Data Barang')
@section('heading', 'Data Barang')

@section('content')

<div class="card">

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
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

    <h3>Pengelolaan Barang</h3>
    <br>

    <button type="button" class="btn" onclick="tampilkanForm('baru')">
        + Barang Baru
    </button>

    <button type="button" class="btn" onclick="tampilkanForm('stok')">
        + Tambah Stok
    </button>

    <br><br>

    <div id="formBaru" style="display:none;">
        <h3>Daftarkan Barang Baru</h3>

        <form action="{{ route('barang.store') }}" method="POST">
            @csrf

            <label>Nama Barang</label>
            <input type="text" name="nama" value="{{ old('nama') }}"
                placeholder="Masukkan nama barang" required>

            <label>Harga Barang</label>
            <input type="number" name="harga" value="{{ old('harga') }}"
                min="0" placeholder="Masukkan harga barang" required>

            <label>Stok Awal</label>
            <input type="number" name="stok" value="{{ old('stok', 0) }}"
                min="0" placeholder="Masukkan jumlah stok awal" required>

            <label>Lokasi Barang</label>
            <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                placeholder="Contoh: Rak A, Rak B, Lantai 2">

            <br><br>
            <button type="submit" class="btn">Simpan Barang Baru</button>
        </form>
    </div>

    <div id="formStok" style="display:none;">
        <h3>Tambah Stok Barang</h3>

        <form action="{{ route('barang.tambahStok') }}" method="POST">
            @csrf

            <label>Cari Nama Barang</label>
            <input type="text" id="cariBarang"
                placeholder="Ketik nama barang yang sudah terdaftar"
                autocomplete="off">

            <input type="hidden" name="barang_id" id="barangId">

            <div id="hasilPencarian"
                style="border:1px solid #ddd; border-radius:6px; margin-top:5px;">
                @foreach($barang as $item)
                    <button type="button"
                        class="pilihanBarang"
                        data-id="{{ $item->id }}"
                        data-nama="{{ $item->nama }}"
                        data-harga="{{ $item->harga }}"
                        data-stok="{{ $item->stok }}"
                        style="display:none; width:100%; padding:10px; text-align:left; border:0; border-bottom:1px solid #eee; background:white; cursor:pointer;">
                        {{ $item->nama }}
                    </button>
                @endforeach
            </div>

            <p id="tidakDitemukan" style="display:none;">
                Barang tidak ditemukan.
            </p>

            <div id="pratinjau"
                style="display:none; margin-top:15px; padding:15px; background:#f2f5fa; border-radius:8px;">
                <h4>Pratinjau Barang</h4>
                <p>Nama Barang: <strong id="namaTerpilih"></strong></p>
                <p>Harga: <strong id="hargaTerpilih"></strong></p>
                <p>Stok Saat Ini: <strong id="stokTerpilih"></strong></p>
            </div>

            <br>

            <label>Jumlah Stok Tambahan</label>
            <input type="number" name="jumlah" min="1"
                placeholder="Masukkan jumlah stok tambahan" required>

            <label>Keterangan</label>
            <input type="text" name="keterangan"
                placeholder="Contoh: Pembelian dari pemasok">

            <br><br>
            <button type="submit" class="btn">Simpan Tambahan Stok</button>
        </form>
    </div>

    <br>
    <hr>
    <br>

    <h3>Daftar Barang</h3>
    <br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($barang as $item)

                @php
                    if ($item->stok == 0) {
                        $warnaStok = '#dc3545';
                    } elseif ($item->stok <= 5) {
                        $warnaStok = '#d69b18';
                    } else {
                        $warnaStok = 'inherit';
                    }
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td style="color: {{ $warnaStok }}; font-weight: {{ $item->stok <= 5 ? 'bold' : 'normal' }};">
                        {{ $item->nama }}
                    </td>

                    <td>
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </td>

                    <td style="color: {{ $warnaStok }}; font-weight: {{ $item->stok <= 5 ? 'bold' : 'normal' }};">
                        {{ $item->stok }}
                    </td>

                    <td>{{ $item->lokasi ?? '-' }}</td>

                    <td>
                        <a href="{{ route('barang.edit', $item->id) }}" class="btn">
                            Edit
                        </a>

                        <form action="{{ route('barang.destroy', $item->id) }}"
                            method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Hapus barang ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6">Belum ada barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

<script>
    function tampilkanForm(pilihan) {
        document.getElementById('formBaru').style.display =
            pilihan === 'baru' ? 'block' : 'none';

        document.getElementById('formStok').style.display =
            pilihan === 'stok' ? 'block' : 'none';
    }

    const cariBarang = document.getElementById('cariBarang');
    const pilihanBarang = document.querySelectorAll('.pilihanBarang');
    const barangId = document.getElementById('barangId');
    const pratinjau = document.getElementById('pratinjau');
    const tidakDitemukan = document.getElementById('tidakDitemukan');

    cariBarang.addEventListener('input', function () {
        const kata = this.value.toLowerCase().trim();
        let ditemukan = 0;

        barangId.value = '';
        pratinjau.style.display = 'none';

        pilihanBarang.forEach(function (item) {
            const cocok = kata !== '' &&
                item.dataset.nama.toLowerCase().includes(kata);

            item.style.display = cocok ? 'block' : 'none';

            if (cocok) ditemukan++;
        });

        tidakDitemukan.style.display =
            kata !== '' && ditemukan === 0 ? 'block' : 'none';
    });

    pilihanBarang.forEach(function (item) {
        item.addEventListener('click', function () {
            barangId.value = this.dataset.id;
            cariBarang.value = this.dataset.nama;

            pilihanBarang.forEach(function (pilihan) {
                pilihan.style.display = 'none';
            });

            document.getElementById('namaTerpilih').textContent =
                this.dataset.nama;

            document.getElementById('hargaTerpilih').textContent =
                'Rp ' + Number(this.dataset.harga).toLocaleString('id-ID');

            document.getElementById('stokTerpilih').textContent =
                this.dataset.stok;

            pratinjau.style.display = 'block';
            tidakDitemukan.style.display = 'none';
        });
    });
</script>

@endsection