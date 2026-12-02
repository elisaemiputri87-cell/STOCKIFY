<?php
require_once __DIR__ . '/../auth.php';
?>
<?php
require_once __DIR__ . '/../classes/Barang.php';

$barang = new Barang();
$dataBarang = $barang->tampilkanBarang();

$totalBarang = count($dataBarang);
$totalStok = 0;
$daftarStokMenipis = [];

foreach ($dataBarang as $item) {
    $totalStok += $item['stok'];

    if ($item['stok'] <= $item['stok_minimum']) {
        $daftarStokMenipis[] = $item;
    }
}

$stokMenipis = count($daftarStokMenipis);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Stockify - Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">

    <style>
        .peringatan {
            background: #fff1f1;
            border: 1px solid #e5aaaa;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            color: #a00000;
        }

        .aman {
            color: #333;
        }

        .menipis {
            color: #c00000;
            font-weight: bold;
        }

        .ringkasan {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .kartu {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            min-width: 180px;
        }
    </style>
</head>
<body>

<?php include __DIR__ . '/../menu.php'; ?>

<h1>Stockify</h1>
<h2>Dashboard</h2>

<div class="ringkasan">
    <div class="kartu">
        <h3>Total Jenis Barang</h3>
        <h2><?= $totalBarang ?></h2>
    </div>

    <div class="kartu">
        <h3>Total Stok</h3>
        <h2><?= $totalStok ?></h2>
    </div>

    <div class="kartu">
        <h3>Barang Stok Menipis</h3>
        <h2><?= $stokMenipis ?></h2>
    </div>
</div>

<?php if ($stokMenipis > 0): ?>
    <div class="peringatan">
        <h3>⚠ Peringatan Stok Menipis!</h3>
        <p>Segera tambahkan stok barang berikut:</p>

        <?php foreach ($daftarStokMenipis as $item): ?>
            <p>
                <?= htmlspecialchars($item['nama_barang']) ?>
                - Stok tersisa: <?= $item['stok'] ?>
                (Minimum: <?= $item['stok_minimum'] ?>)
            </p>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="kartu">
        <h3>Semua stok barang aman.</h3>
    </div>
<?php endif; ?>

<h3>Daftar Barang</h3>

<table>
    <tr>
        <th>Kode</th>
        <th>Nama Barang</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Status</th>
    </tr>

    <?php foreach ($dataBarang as $item): ?>
    <tr>
        <td><?= htmlspecialchars($item['kode_barang']) ?></td>
        <td><?= htmlspecialchars($item['nama_barang']) ?></td>
        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
        <td><?= $item['stok'] ?></td>
        <td class="<?= $item['stok'] <= $item['stok_minimum'] ? 'menipis' : 'aman' ?>">
            <?= $item['stok'] <= $item['stok_minimum']
                ? 'Stok Menipis'
                : 'Aman' ?>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
