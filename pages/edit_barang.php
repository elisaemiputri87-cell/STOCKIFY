<?php
require_once __DIR__ . '/../auth.php';
?>
<?php
require_once __DIR__ . '/../classes/Barang.php';

$barang = new Barang();

$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    die("ID barang tidak valid.");
}

$data = $barang->ambilBarang($id);

if (!$data) {
    die("Barang tidak ditemukan.");
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Proses hapus barang
    if (isset($_POST['hapus'])) {
        $berhasil = $barang->hapusBarang($id);

        if ($berhasil) {
            header("Location: barang.php");
            exit;
        } else {
            $pesan = "Barang tidak dapat dihapus karena memiliki riwayat stok atau transaksi.";
        }

    // Proses edit barang
    } else {
        $berhasil = $barang->ubahBarang(
            $id,
            $_POST['nama'],
            $_POST['harga'],
            $_POST['minimum'],
            $_POST['lokasi']
        );

        if ($berhasil) {
            header("Location: barang.php");
            exit;
        } else {
            $pesan = "Gagal mengubah barang.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang - Stockify</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<?php include __DIR__ . '/../menu.php'; ?>

<h1>Edit Barang</h1>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">
    Kode Barang:
    <input type="text"
           value="<?= htmlspecialchars($data['kode_barang']) ?>"
           disabled><br><br>

    Nama Barang:
    <input type="text" name="nama"
           value="<?= htmlspecialchars($data['nama_barang']) ?>"
           required><br><br>

    Harga:
    <input type="number" name="harga"
           value="<?= htmlspecialchars($data['harga']) ?>"
           min="0" required><br><br>

    Stok Minimum:
    <input type="number" name="minimum"
           value="<?= htmlspecialchars($data['stok_minimum']) ?>"
           min="0" required><br><br>

    Lokasi:
    <input type="text" name="lokasi"
           value="<?= htmlspecialchars($data['lokasi'] ?? '') ?>"><br><br>

    <button type="submit">Simpan Perubahan</button>
    <a href="barang.php">Batal</a>
</form>

<br>

<form method="POST"
      onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
    <button type="submit" name="hapus"
            style="background:#B33A3A;">
        Hapus Barang
    </button>
</form>

</body>
</html>
