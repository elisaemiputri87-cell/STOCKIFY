
<?php
require_once __DIR__ . '/../config/Database.php';

class Transaksi {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->koneksi();
    }

    public function prosesKeranjang(
        $daftarBarang,
        $metode,
        $uangDiberikan
    ) {
        try {
            if (empty($daftarBarang)) {
                throw new Exception("Keranjang masih kosong!");
            }

            if (!in_array($metode, ['Tunai', 'QRIS', 'Transfer'])) {
                throw new Exception("Metode pembayaran tidak valid!");
            }

            $this->conn->beginTransaction();

            $total = 0;
            $detail = [];

            foreach ($daftarBarang as $item) {
                $id = (int) $item['id_barang'];
                $jumlah = (int) $item['jumlah'];

                if ($jumlah <= 0) {
                    throw new Exception("Jumlah barang tidak valid!");
                }

                $sql = "SELECT * FROM barang
                        WHERE id_barang = ? FOR UPDATE";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$id]);
                $barang = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$barang) {
                    throw new Exception("Barang tidak ditemukan!");
                }

                if ($jumlah > $barang['stok']) {
                    throw new Exception(
                        "Stok {$barang['nama_barang']} tidak mencukupi!"
                    );
                }

                $subtotal = $barang['harga'] * $jumlah;
                $total += $subtotal;

                $detail[] = [
                    'id_barang' => $id,
                    'nama' => $barang['nama_barang'],
                    'harga' => $barang['harga'],
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal
                ];
            }

            $uangDiberikan = ($metode == 'Tunai')
                ? $uangDiberikan : 0;

            if ($metode == 'Tunai' && $uangDiberikan < $total) {
                throw new Exception("Uang pembayaran kurang!");
            }

            $kembalian = ($metode == 'Tunai')
                ? $uangDiberikan - $total : 0;

            $idKasir = $_SESSION["user_id"] ?? null;

            $sql = "INSERT INTO transaksi
            (id_kasir, total, metode_pembayaran, uang_diberikan, kembalian)
            VALUES (?, ?, ?, ?, ?)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
            $idKasir, $total, $metode, $uangDiberikan, $kembalian
            ]);

            $id_transaksi = $this->conn->lastInsertId();

            foreach ($detail as $item) {
                $sql = "INSERT INTO detail_transaksi
                        (id_transaksi, id_barang, jumlah, harga, subtotal)
                        VALUES (?, ?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([
                    $id_transaksi,
                    $item['id_barang'],
                    $item['jumlah'],
                    $item['harga'],
                    $item['subtotal']
                ]);

                $sql = "UPDATE barang
                        SET stok = stok - ?
                        WHERE id_barang = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([
                    $item['jumlah'],
                    $item['id_barang']
                ]);

                $sql = "INSERT INTO riwayat_stok
                        (id_barang, jenis, jumlah, keterangan)
                        VALUES (?, 'KELUAR', ?, 'Penjualan')";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([
                    $item['id_barang'],
                    $item['jumlah']
                ]);
            }

            $this->conn->commit();

            return [
                'status' => true,
                'id_transaksi' => $id_transaksi,
                'total' => $total,
                'metode' => $metode,
                'uang' => $uangDiberikan,
                'kembalian' => $kembalian,
                'detail' => $detail
            ];

        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            return [
                'status' => false,
                'pesan' => $e->getMessage()
            ];
        }
    }
}
