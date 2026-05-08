<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Produk.php';

class Transaksi {
    private PDO $db;
    private Produk $produkModel;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->produkModel = new Produk();
    }


    public function kurangiStok(int $produkId, int $jumlah, string $keterangan = ''): array {
        // Validasi jumlah transaksi tidak negatif (CPMK093)
        if ($jumlah <= 0) {
            throw new InvalidArgumentException("Jumlah transaksi harus lebih dari 0.");
        }

        $produk = $this->produkModel->getById($produkId);
        if (!$produk) {
            throw new RuntimeException("Produk tidak ditemukan.");
        }

        if ($produk['stok'] < $jumlah) {
            throw new RuntimeException(
                "Stok tidak mencukupi. Stok tersedia: {$produk['stok']} unit."
            );
        }

        $this->db->beginTransaction();
        try {

            $stokBaru = $produk['stok'] - $jumlah;
            $this->produkModel->updateStok($produkId, $stokBaru);

            $stmt = $this->db->prepare(
                "INSERT INTO transaksi (produk_id, jumlah, keterangan) VALUES (?, ?, ?)"
            );
            $stmt->execute([$produkId, $jumlah, $keterangan]);

            $this->db->commit();

            return [
                'sukses'      => true,
                'stok_baru'   => $stokBaru,
                'menipis'     => $stokBaru < 5,
                'nama_produk' => $produk['nama'],
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }


    public function getRiwayat(int $limit = 50): array {
        $stmt = $this->db->prepare(
            "SELECT t.*, p.nama as nama_produk, p.jenis 
             FROM transaksi t
             JOIN produk p ON t.produk_id = p.id
             ORDER BY t.tanggal DESC
             LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }


    public function getRekapPerProduk(): array {
        $stmt = $this->db->query(
            "SELECT p.nama, p.jenis, COUNT(t.id) as total_transaksi, 
                    SUM(t.jumlah) as total_terjual
             FROM transaksi t
             JOIN produk p ON t.produk_id = p.id
             GROUP BY t.produk_id, p.nama, p.jenis
             ORDER BY total_terjual DESC"
        );
        return $stmt->fetchAll();
    }
}