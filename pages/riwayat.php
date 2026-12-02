<?php
require_once __DIR__ . '/../auth.php';
?>
<?php
require_once __DIR__ . '/../config/Database.php';

$database = new Database();
$conn = $database->koneksi();

// Mengambil riwayat stok
$sqlStok = "SELECT r.*, b.nama_barang
            FROM riwayat_stok r
            JOIN barang b ON r.id_barang = b.id_barang
            ORDER BY r.tanggal DESC";

$stmt = $conn->prepare($sqlStok);
$stmt->execute();
$riwayatStok = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mengambil riwayat transaksi
$sqlTransaksi = "SELECT 
                    t.id_transaksi,
                    t.tanggal,
                    t.total,
                    t.metode_pembayaran,
                    u.nama AS nama_kasir,
                    d.jumlah,
                    d.harga,
                    b.nama_barang
                 FROM transaksi t
                 JOIN detail_transaksi d
                    ON t.id_transaksi = d.id_transaksi
                 JOIN barang b
                    ON d.id_barang = b.id_barang
                 LEFT JOIN users u
                    ON t.id_kasir = u.id
                 ORDER BY t.tanggal DESC";

$stmt = $conn->prepare($sqlTransaksi);
$stmt->execute();
$riwayatTransaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>


    <meta charset="UTF-8">
    <title>Riwayat - Stockify</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
    <?php include __DIR__ . '/../menu.php'; ?>

<h1>Stockify - Riwayat</h1>

<h2>Riwayat Penjualan</h2>

<table>
    <tr>
        <th>Tanggal</th>
        <th>Nama Barang</th>
        <th>Jumlah</th>
        <th>Total</th>
        <th>Pembayaran</th>
        <th>Nama Kasir</th>
    </tr>

    <?php foreach ($riwayatTransaksi as $item): ?>
    <tr>
        <td><?= $item['tanggal'] ?></td>
        <td><?= htmlspecialchars($item['nama_barang']) ?></td>
        <td><?= $item['jumlah'] ?></td>
        <td>Rp <?= number_format($item['total'], 0, ',', '.') ?></td>
        <td><?= htmlspecialchars($item['metode_pembayaran']) ?></td>
     <td><?= htmlspecialchars($item['nama_kasir'] ?? 'Belum tercatat') ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Riwayat Perubahan Stok</h2>

<table>
    <tr>
        <th>Tanggal</th>
        <th>Nama Barang</th>
        <th>Jenis</th>
        <th>Jumlah</th>
        <th>Keterangan</th>
    </tr>

    <?php foreach ($riwayatStok as $item): ?>
    <tr>
        <td><?= $item['tanggal'] ?></td>
        <td><?= htmlspecialchars($item['nama_barang']) ?></td>
        <td><?= $item['jenis'] ?></td>
        <td><?= $item['jumlah'] ?></td>
        <td><?= htmlspecialchars($item['keterangan'] ?? '-') ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
