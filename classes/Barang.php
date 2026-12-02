
<?php
require_once __DIR__ . '/../config/Database.php';

class Barang {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->koneksi();
    }

    public function tampilkanBarang() {
        $sql = "SELECT * FROM barang ORDER BY id_barang DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tambahBarang($kode, $nama, $harga, $stok, $minimum, $lokasi) {
        $sql = "INSERT INTO barang
                (kode_barang, nama_barang, harga, stok, stok_minimum, lokasi)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $kode, $nama, $harga, $stok, $minimum, $lokasi
        ]);
    }

    public function ambilBarang($id) {
        $sql = "SELECT * FROM barang WHERE id_barang = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function ubahBarang($id, $nama, $harga, $minimum, $lokasi) {
        $sql = "UPDATE barang SET
                nama_barang = ?,
                harga = ?,
                stok_minimum = ?,
                lokasi = ?
                WHERE id_barang = ?";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $nama, $harga, $minimum, $lokasi, $id
        ]);
    }
    public function hapusBarang($id) {
    $sql = "SELECT COUNT(*) FROM riwayat_stok
            WHERE id_barang = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$id]);

    if ($stmt->fetchColumn() > 0) {
        return false;
    }

    $sql = "DELETE FROM barang WHERE id_barang = ?";
    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([$id]);
}
}
