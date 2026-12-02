<?php
require_once __DIR__ . '/../auth.php';
?>
<?php
require_once __DIR__ . '/../classes/Barang.php';
require_once __DIR__ . '/../classes/BarangMasuk.php';

$barang = new Barang();
$barangMasuk = new BarangMasuk();

$dataBarang = $barang->tampilkanBarang();
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) ($_POST['id_barang'] ?? 0);
    $jumlah = (int) ($_POST['jumlah'] ?? 0);
    $keterangan = $_POST['keterangan'] ?? '';

    $pesan = $barangMasuk->tambahStok(
        $id, $jumlah, $keterangan
    );

    $dataBarang = $barang->tampilkanBarang();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Barang Masuk - Stockify</title>
    <link rel="stylesheet" href="../assets/style.css">

    <style>
        .pencarian {
            position: relative;
            width: 300px;
        }

        .saran {
            position: absolute;
            background: white;
            width: 100%;
            border: 1px solid #ddd;
            z-index: 10;
        }

        .pilihan {
            padding: 12px;
            cursor: pointer;
        }

        .pilihan:hover {
            background: #e8f5ed;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../menu.php'; ?>

<h1>Stockify - Barang Masuk</h1>

<h2>Tambah Stok Barang</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST" id="formStok">

    <label>Cari Nama Barang:</label><br>

    <div class="pencarian">
        <input type="text" id="cariBarang"
        placeholder="Ketik nama barang..."
        autocomplete="off" required>

        <div id="daftarSaran" class="saran"></div>
    </div>

    <input type="hidden" name="id_barang" id="idBarang">

    <br><br>

    <label>Jumlah Stok Masuk:</label><br>
    <input type="number" name="jumlah" min="1" required>

    <br><br>

    <label>Keterangan:</label><br>
    <input type="text" name="keterangan"
    placeholder="Contoh: Pembelian persediaan">

    <br><br>

    <button type="submit">Tambah Stok</button>

</form>

<script>
const dataBarang = <?= json_encode($dataBarang) ?>;

const input = document.getElementById('cariBarang');
const saran = document.getElementById('daftarSaran');
const idBarang = document.getElementById('idBarang');

input.addEventListener('input', function() {
    const kata = this.value.toLowerCase();

    idBarang.value = "";
    saran.innerHTML = "";

    if (kata === "") return;

    const hasil = dataBarang.filter(item =>
        item.nama_barang.toLowerCase().includes(kata)
    );

    hasil.forEach(item => {
        const pilihan = document.createElement('div');
        pilihan.className = "pilihan";
        pilihan.textContent = item.nama_barang +
            " (Stok: " + item.stok + ")";

        pilihan.addEventListener('click', function() {
            input.value = item.nama_barang;
            idBarang.value = item.id_barang;
            saran.innerHTML = "";
        });

        saran.appendChild(pilihan);
    });
});

document.getElementById('formStok').addEventListener('submit', function(e) {
    if (!idBarang.value) {
        e.preventDefault();
        alert("Silakan pilih barang dari hasil pencarian!");
    }
});
</script>

</body>
</html>
