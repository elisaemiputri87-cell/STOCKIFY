<?php
require_once __DIR__ . '/../auth.php';
?>
<?php
require_once __DIR__ . '/../classes/Barang.php';

$barang = new Barang();
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $berhasil = $barang->tambahBarang(
        $_POST['kode'],
        $_POST['nama'],
        $_POST['harga'],
        $_POST['stok'],
        $_POST['minimum'],
        $_POST['lokasi']
    );

    if ($berhasil) {
        $pesan = "Barang berhasil ditambahkan!";
    }
}

$dataBarang = $barang->tampilkanBarang();

$cari = trim($_GET['cari'] ?? '');

if ($cari !== '') {
    $dataBarang = array_filter($dataBarang, function ($item) use ($cari) {
        return stripos($item['nama_barang'], $cari) !== false
            || stripos($item['kode_barang'], $cari) !== false
            || stripos($item['lokasi'] ?? '', $cari) !== false;
    });
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang - Stockify</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<?php include __DIR__ . '/../menu.php'; ?>

<h1>Stockify - Data Barang</h1>

<h2>Tambah Barang</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">
    Kode Barang:
    <input type="text" name="kode" required><br><br>

    Nama Barang:
    <input type="text" name="nama" required><br><br>

    Harga:
    <input type="number" name="harga" min="0" required><br><br>

    Stok:
    <input type="number" name="stok" min="0" required><br><br>

    Stok Minimum:
    <input type="number" name="minimum" min="0" value="5" required><br><br>

    Lokasi:
    <input type="text" name="lokasi"><br><br>

    <button type="submit">Simpan Barang</button>
</form>

<hr>

<h2>Daftar Barang</h2>

<form method="GET">
    <input
        type="text"
        name="cari"
        placeholder="Cari nama, kode, atau lokasi barang..."
        value="<?= htmlspecialchars($cari) ?>"
    >
    <button type="submit">Cari</button>
    <a href="barang.php">Reset</a>
</form>

<table>
    <tr>
        <th>Kode</th>
        <th>Nama Barang</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Lokasi Penyimpanan</th>
        <th>Aksi</th>
    </tr>

    <?php if (count($dataBarang) > 0): ?>
        <?php foreach ($dataBarang as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['kode_barang']) ?></td>
            <td><?= htmlspecialchars($item['nama_barang']) ?></td>
            <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
            <td><?= $item['stok'] ?></td>
            <td><?= htmlspecialchars($item['lokasi'] ?? '-') ?></td>
            <td>
                <a href="edit_barang.php?id=<?= $item['id_barang'] ?>">
                    <button type="button">Edit</button>
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6">Barang tidak ditemukan.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>