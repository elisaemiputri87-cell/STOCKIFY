<?php
require_once __DIR__ . '/../auth.php';
?>
<?php
require_once __DIR__ . '/../classes/Barang.php';
require_once __DIR__ . '/../classes/Transaksi.php';

$barang = new Barang();
$transaksi = new Transaksi();

$dataBarang = $barang->tampilkanBarang();
$pesan = "";
$ringkasan = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $daftarBarang = json_decode($_POST['daftar_barang'] ?? '[]', true);
    $metode = $_POST['metode'] ?? '';
    $uang = (float) ($_POST['uang_diberikan'] ?? 0);

    if (!is_array($daftarBarang)) {
        $daftarBarang = [];
    }

    $hasil = $transaksi->prosesKeranjang(
        $daftarBarang,
        $metode,
        $uang
    );

    if ($hasil['status']) {
        $ringkasan = $hasil;
    } else {
        $pesan = $hasil['pesan'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Stockify</title>
    <link rel="stylesheet" href="../assets/style.css">

    <style>
        .kasir {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 25px;
            margin-top: 25px;
        }

        .panel {
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            padding: 22px;
        }

        .pencarian {
            position: relative;
        }

        .pencarian input {
            width: 100%;
        }

        .saran {
            position: absolute;
            top: 45px;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            z-index: 10;
        }

        .pilihan {
            padding: 12px;
            cursor: pointer;
        }

        .pilihan:hover {
            background: #eeeeee;
        }

        .tombol-tambah {
            margin-top: 12px;
        }

        .keranjang {
            width: 100%;
            border-collapse: collapse;
        }

        .keranjang th,
        .keranjang td {
            padding: 10px 6px;
            font-size: 14px;
        }

        .jumlah-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .jumlah-control button {
            padding: 5px 10px;
        }

        .hapus {
            background: #777;
            padding: 7px 10px;
        }

        .total-besar {
            font-size: 27px;
            font-weight: bold;
            color: #292929;
            margin: 15px 0;
        }

        .pembayaran {
            width: 100%;
            margin-top: 10px;
        }

        .pembayaran input,
        .pembayaran select {
            width: 100%;
            margin-top: 8px;
        }

        .proses {
            width: 100%;
            margin-top: 20px;
            padding: 15px;
            font-size: 16px;
        }

        .kosong {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        .ringkasan {
            max-width: 600px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 25px;
            margin-top: 25px;
        }

        .baris {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin: 14px 0;
        }

        @media(max-width: 800px) {
            .kasir {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<?php include __DIR__ . '/../menu.php'; ?>

<h1>Kasir Stockify</h1>
<p>Kelola pembelian dan pembayaran pelanggan.</p>

<?php if ($pesan): ?>
    <p style="color:#b42318;">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<?php if (!$ringkasan): ?>

<div class="kasir">

    <div class="panel">
        <h2>Daftar Barang</h2>

        <div class="pencarian">
            <input
                type="text"
                id="cariBarang"
                placeholder="Cari nama barang..."
                autocomplete="off"
            >
            <div id="daftarSaran" class="saran"></div>
        </div>

        <div id="infoBarang" style="margin-top:15px;"></div>

        <label>Jumlah:</label><br>
        <input type="number" id="jumlahBarang"
               min="1" value="1">

        <br>

        <button type="button" class="tombol-tambah"
                id="tambahBarang">
            + Tambah ke Keranjang
        </button>

        <h2>Keranjang Belanja</h2>

        <table class="keranjang">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="isiKeranjang">
                <tr>
                    <td colspan="5" class="kosong">
                        Keranjang masih kosong
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="panel">
        <h2>Pembayaran</h2>

        <p>Total Belanja</p>
        <div class="total-besar" id="totalBelanja">
            Rp0
        </div>

        <form method="POST" id="formKasir">

            <input type="hidden"
                   name="daftar_barang"
                   id="dataKeranjang">

            <div class="pembayaran">
                <label>Metode Pembayaran:</label>

                <select name="metode" id="metode" required>
                    <option value="Tunai">Tunai</option>
                    <option value="QRIS">QRIS</option>
                    <option value="Transfer">Transfer</option>
                </select>
            </div>

            <div class="pembayaran" id="bagianTunai">
                <label>Uang Diberikan:</label>
                <input type="number"
                       name="uang_diberikan"
                       id="uangDiberikan"
                       min="0"
                       placeholder="Masukkan uang pembeli">

                <p>Kembalian:</p>
                <div class="total-besar" id="kembalian">
                    Rp0
                </div>
            </div>

            <button type="submit"
                    class="proses"
                    id="tombolProses">
                Proses Pembayaran
            </button>

        </form>
    </div>

</div>


<?php else: ?>

<div class="ringkasan" id="struk">

    <div style="text-align:center;">
        <h2>STOCKIFY</h2>
        <p>Struk Pembelian</p>
        <p>Terima kasih telah berbelanja!</p>
    </div>

    <hr>

    <div class="baris">
        Nomor Transaksi
        <b>#<?= $ringkasan['id_transaksi'] ?></b>
    </div>

    <div class="baris">
        Tanggal
        <b><?= date('d-m-Y H:i') ?></b>
    </div>

    <hr>

    <h3>Detail Pembelian</h3>

    <?php foreach ($ringkasan['detail'] as $item): ?>
        <div style="margin:15px 0;">
            <b><?= htmlspecialchars($item['nama']) ?></b>

            <div class="baris">
                <?= $item['jumlah'] ?> x
                Rp <?= number_format($item['harga'], 0, ',', '.') ?>

                <b>
                    Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                </b>
            </div>
        </div>
    <?php endforeach; ?>

    <hr>

    <div class="baris">
        Total Belanja
        <b>
            Rp <?= number_format($ringkasan['total'], 0, ',', '.') ?>
        </b>
    </div>

    <div class="baris">
        Metode Pembayaran
        <b><?= htmlspecialchars($ringkasan['metode']) ?></b>
    </div>

    <?php if ($ringkasan['metode'] == 'Tunai'): ?>

        <div class="baris">
            Uang Diberikan
            <b>
                Rp <?= number_format($ringkasan['uang'], 0, ',', '.') ?>
            </b>
        </div>

        <div class="baris">
            Kembalian
            <b>
                Rp <?= number_format($ringkasan['kembalian'], 0, ',', '.') ?>
            </b>
        </div>

    <?php endif; ?>

    <hr>

    <p style="text-align:center;">
        Barang yang sudah dibeli tidak dapat dikembalikan.
    </p>

</div>

<div style="margin-top:20px;">
    <button onclick="window.print()">Cetak Struk</button>

    <button onclick="window.location.href='penjualan.php'">
        Transaksi Baru
    </button>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }

    #struk, #struk * {
        visibility: visible;
    }

    #struk {
        position: absolute;
        left: 0;
        top: 0;
        width: 75mm;
        border: none;
        padding: 10px;
        margin: 0;
    }
}
</style>

<?php endif; ?>


<script>
const dataBarang = <?= json_encode($dataBarang) ?>;

let keranjang = [];
let barangDipilih = null;

const cari = document.getElementById('cariBarang');
const saran = document.getElementById('daftarSaran');
const info = document.getElementById('infoBarang');

if (cari) {

    cari.addEventListener('input', function() {
        const kata = this.value.toLowerCase();
        saran.innerHTML = '';
        barangDipilih = null;
        info.innerHTML = '';

        if (!kata) return;

        const hasil = dataBarang.filter(item =>
            item.nama_barang.toLowerCase().includes(kata)
        );

        hasil.forEach(item => {
            const pilihan = document.createElement('div');
            pilihan.className = 'pilihan';
            pilihan.textContent = item.nama_barang +
                ' - Rp' + Number(item.harga).toLocaleString('id-ID');

            pilihan.onclick = function() {
                barangDipilih = item;
                cari.value = item.nama_barang;

                info.textContent =
                    'Harga: Rp' +
                    Number(item.harga).toLocaleString('id-ID') +
                    ' | Stok: ' + item.stok;

                saran.innerHTML = '';
            };

            saran.appendChild(pilihan);
        });
    });

    document.getElementById('tambahBarang')
        .addEventListener('click', function() {

        if (!barangDipilih) {
            alert('Pilih barang terlebih dahulu!');
            return;
        }

        const jumlah = parseInt(
            document.getElementById('jumlahBarang').value
        );

        if (!jumlah || jumlah < 1) {
            alert('Jumlah barang tidak valid!');
            return;
        }

        const sudahAda = keranjang.find(item =>
            item.id_barang == barangDipilih.id_barang
        );

        const jumlahAkhir = jumlah +
            (sudahAda ? sudahAda.jumlah : 0);

        if (jumlahAkhir > Number(barangDipilih.stok)) {
            alert('Jumlah melebihi stok tersedia!');
            return;
        }

        if (sudahAda) {
            sudahAda.jumlah += jumlah;
        } else {
            keranjang.push({
                id_barang: barangDipilih.id_barang,
                nama: barangDipilih.nama_barang,
                harga: Number(barangDipilih.harga),
                stok: Number(barangDipilih.stok),
                jumlah: jumlah
            });
        }

        cari.value = '';
        document.getElementById('jumlahBarang').value = 1;
        info.innerHTML = '';
        barangDipilih = null;

        tampilkanKeranjang();
    });

    function tampilkanKeranjang() {
        const isi = document.getElementById('isiKeranjang');
        isi.innerHTML = '';

        let total = 0;

        if (keranjang.length === 0) {
            isi.innerHTML =
                '<tr><td colspan="5" class="kosong">' +
                'Keranjang masih kosong</td></tr>';
        }

        keranjang.forEach((item, index) => {
            const subtotal = item.harga * item.jumlah;
            total += subtotal;

            const tr = document.createElement('tr');

            const nama = document.createElement('td');
            nama.textContent = item.nama;

            const harga = document.createElement('td');
            harga.textContent =
                'Rp' + item.harga.toLocaleString('id-ID');

            const jumlah = document.createElement('td');
            const kontrol = document.createElement('div');
            kontrol.className = 'jumlah-control';

            const kurang = document.createElement('button');
            kurang.type = 'button';
            kurang.textContent = '-';
            kurang.onclick = () => ubahJumlah(index, -1);

            const angka = document.createElement('span');
            angka.textContent = item.jumlah;

            const tambah = document.createElement('button');
            tambah.type = 'button';
            tambah.textContent = '+';
            tambah.onclick = () => ubahJumlah(index, 1);

            kontrol.append(kurang, angka, tambah);
            jumlah.appendChild(kontrol);

            const sub = document.createElement('td');
            sub.textContent =
                'Rp' + subtotal.toLocaleString('id-ID');

            const hapus = document.createElement('td');
            const tombolHapus = document.createElement('button');
            tombolHapus.type = 'button';
            tombolHapus.textContent = 'X';
            tombolHapus.className = 'hapus';
            tombolHapus.onclick = () => {
                keranjang.splice(index, 1);
                tampilkanKeranjang();
            };

            hapus.appendChild(tombolHapus);

            tr.append(nama, harga, jumlah, sub, hapus);
            isi.appendChild(tr);
        });

        document.getElementById('totalBelanja').textContent =
            'Rp' + total.toLocaleString('id-ID');

        document.getElementById('dataKeranjang').value =
            JSON.stringify(keranjang.map(item => ({
                id_barang: item.id_barang,
                jumlah: item.jumlah
            })));

        hitungKembalian();
    }

    function ubahJumlah(index, perubahan) {
        const item = keranjang[index];
        const jumlahBaru = item.jumlah + perubahan;

        if (jumlahBaru < 1) return;

        if (jumlahBaru > item.stok) {
            alert('Stok tidak mencukupi!');
            return;
        }

        item.jumlah = jumlahBaru;
        tampilkanKeranjang();
    }

    function hitungKembalian() {
        const total = keranjang.reduce(
            (sum, item) => sum + item.harga * item.jumlah, 0
        );

        const uang = Number(
            document.getElementById('uangDiberikan').value
        );

        const kembali = Math.max(0, uang - total);

        document.getElementById('kembalian').textContent =
            'Rp' + kembali.toLocaleString('id-ID');
    }

    const metode = document.getElementById('metode');
    const bagianTunai = document.getElementById('bagianTunai');
    const uang = document.getElementById('uangDiberikan');

    function aturPembayaran() {
        const tunai = metode.value === 'Tunai';

        bagianTunai.style.display = tunai ? 'block' : 'none';
        uang.required = tunai;

        hitungKembalian();
    }

    metode.addEventListener('change', aturPembayaran);
    uang.addEventListener('input', hitungKembalian);

    aturPembayaran();
    tampilkanKeranjang();

    document.getElementById('formKasir')
        .addEventListener('submit', function(e) {

        if (keranjang.length === 0) {
            e.preventDefault();
            alert('Keranjang masih kosong!');
            return;
        }

        const total = keranjang.reduce(
            (sum, item) => sum + item.harga * item.jumlah, 0
        );

        if (metode.value === 'Tunai' &&
            Number(uang.value) < total) {
            e.preventDefault();
            alert('Uang pembayaran masih kurang!');
        }
    });
}
</script>

</body>
</html>
