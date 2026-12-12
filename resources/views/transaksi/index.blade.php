
@extends('layouts.app')

@section('title', 'Transaksi')
@section('heading', 'Transaksi Penjualan')

@section('content')

<div class="card form-card">
    <h3>Penjualan Barang</h3>
    <br>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="success" style="background:#ffe1e1;color:#a32020">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="success" style="background:#ffe1e1;color:#a32020">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if($barang->isEmpty())
        <p>Belum ada barang yang memiliki stok.</p>
    @else

        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf

            <label>Cari Nama Barang</label>
            <input
                type="text"
                id="cariBarang"
                placeholder="Ketik nama barang..."
                autocomplete="off"
            >

            <input
                type="hidden"
                name="barang_id"
                id="barangId"
                required
            >

            <div id="hasilPencarian" style="margin-top:10px">
                @foreach($barang as $item)
                    <button
                        type="button"
                        class="pilihan-barang"
                        data-id="{{ $item->id }}"
                        data-nama="{{ $item->nama }}"
                        data-harga="{{ $item->harga }}"
                        data-stok="{{ $item->stok }}"
                        style="display:none;width:100%;text-align:left;padding:12px;margin-bottom:8px;border:1px solid #ddd;border-radius:8px;background:white;cursor:pointer"
                    >
                        <strong>{{ $item->nama }}</strong>
                        <br>
                        Harga: Rp {{ number_format($item->harga, 0, ',', '.') }}
                        <br>
                        Stok: {{ $item->stok }}
                    </button>
                @endforeach
            </div>

            <p id="tidakAda" style="display:none;color:#a32020">
                Barang tidak ditemukan.
            </p>

            <div id="pratinjau" class="card"
                style="display:none;margin-top:20px;background:#f3f6fb">

                <h3>Detail Barang</h3>
                <br>
                <p>Nama: <strong id="previewNama"></strong></p>
                <p>Harga satuan: <strong id="previewHarga"></strong></p>
                <p>Stok tersedia: <strong id="previewStok"></strong></p>
            </div>

            <br>

            <label>Jumlah Pembelian</label>
            <input
                type="number"
                name="jumlah"
                id="jumlah"
                min="1"
                value="{{ old('jumlah', 1) }}"
                required
            >

            <div class="card" style="background:#f3f6fb;margin-bottom:20px">
                <p>Total Pembayaran</p>
                <h2 id="totalHarga" style="color:#315b9a">
                    Rp 0
                </h2>
            </div>

            <button type="submit" class="btn">
                Proses Transaksi
            </button>
        </form>

    @endif
</div>

<script>
    const cari = document.getElementById('cariBarang');
    const pilihan = document.querySelectorAll('.pilihan-barang');
    const barangId = document.getElementById('barangId');
    const pratinjau = document.getElementById('pratinjau');
    const tidakAda = document.getElementById('tidakAda');
    const jumlah = document.getElementById('jumlah');
    const totalHarga = document.getElementById('totalHarga');

    let hargaSatuan = 0;
    let stokTersedia = 0;

    function hitungTotal() {
        const banyak = Number(jumlah.value) || 0;
        const total = hargaSatuan * banyak;

        totalHarga.textContent =
            'Rp ' + total.toLocaleString('id-ID');
    }

    cari.addEventListener('input', function () {
        const kata = cari.value.toLowerCase().trim();
        let ditemukan = 0;

        barangId.value = '';
        hargaSatuan = 0;
        stokTersedia = 0;
        pratinjau.style.display = 'none';
        totalHarga.textContent = 'Rp 0';

        pilihan.forEach(function (item) {
            const cocok = item.dataset.nama.toLowerCase().includes(kata);

            item.style.display =
                kata !== '' && cocok ? 'block' : 'none';

            if (kata !== '' && cocok) {
                ditemukan++;
            }
        });

        tidakAda.style.display =
            kata !== '' && ditemukan === 0 ? 'block' : 'none';
    });

    pilihan.forEach(function (item) {
        item.addEventListener('click', function () {
            barangId.value = item.dataset.id;
            cari.value = item.dataset.nama;

            hargaSatuan = Number(item.dataset.harga);
            stokTersedia = Number(item.dataset.stok);

            document.getElementById('previewNama').textContent =
                item.dataset.nama;

            document.getElementById('previewHarga').textContent =
                'Rp ' + hargaSatuan.toLocaleString('id-ID');

            document.getElementById('previewStok').textContent =
                stokTersedia;

            jumlah.value = 1;
            jumlah.max = stokTersedia;

            pratinjau.style.display = 'block';
            tidakAda.style.display = 'none';

            pilihan.forEach(function (lain) {
                lain.style.display = 'none';
            });

            hitungTotal();
        });
    });

    jumlah.addEventListener('input', hitungTotal);
</script>

@endsection
