
<?php
require_once __DIR__ . '/../config/Database.php';

class BarangMasuk {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->koneksi();
    }

    public function tambahStok($id_barang, $jumlah, $keterangan) {
        try {
            if ($jumlah <= 0) {
                throw new Exception("Jumlah stok harus lebih dari 0!");
            }

            $this->conn->beginTransaction();

            $sql = "SELECT * FROM barang
                    WHERE id_barang = ? FOR UPDATE";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$id_barang]);

            $barang = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$barang) {
                throw new Exception("Barang tidak ditemukan!");
            }

            $sql = "UPDATE barang
                    SET stok = stok + ?
                    WHERE id_barang = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$jumlah, $id_barang]);

            $sql = "INSERT INTO barang_masuk
                    (id_barang, jumlah, keterangan)
                    VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $id_barang, $jumlah, $keterangan
            ]);

            $sql = "INSERT INTO riwayat_stok
                    (id_barang, jenis, jumlah, keterangan)
                    VALUES (?, 'MASUK', ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $id_barang, $jumlah, $keterangan
            ]);

            $this->conn->commit();

            return "Stok berhasil ditambahkan!";

        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            return $e->getMessage();
        }
    }
}
