<?php
require_once 'auth.php';

$conn = new mysqli("localhost", "root", "", "stok_barang");

if ($conn->connect_error) {
    die("Koneksi database gagal.");
}

if ($_SESSION["role"] !== "owner") {
    die("Akses ditolak. Halaman ini khusus Owner.");
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"]);
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($nama === "" || $username === "" || $password === "") {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (strlen($password) < 6) {
        $pesan = "PIN/password minimal 6 karakter.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = "kasir";
        $status = "aktif";

        $stmt = $conn->prepare(
            "INSERT INTO users (nama, username, password_hash, role, status)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssss",
            $nama,
            $username,
            $hash,
            $role,
            $status
        );

        if ($stmt->execute()) {
            $pesan = "Akun kasir berhasil ditambahkan!";
        } else {
            $pesan = "Gagal. Username mungkin sudah digunakan.";
        }

        $stmt->close();
    }
}

$result = $conn->query(
    "SELECT id, nama, username, status FROM users WHERE role = 'kasir' ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Karyawan</title>
</head>
<body>

<h2>Manajemen Karyawan Stockify</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<h3>Tambah Kasir</h3>

<form method="POST">
    <p>Nama Karyawan</p>
    <input type="text" name="nama" required>

    <p>Username / ID Kasir</p>
    <input type="text" name="username" required>

    <p>PIN / Password</p>
    <input type="password" name="password" required>

    <br><br>
    <button type="submit">Tambah Karyawan</button>
</form>

<hr>

<h3>Daftar Karyawan</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Username</th>
        <th>Status</th>
    </tr>

    <?php $no = 1; ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row["nama"]) ?></td>
        <td><?= htmlspecialchars($row["username"]) ?></td>
        <td><?= htmlspecialchars($row["status"]) ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>