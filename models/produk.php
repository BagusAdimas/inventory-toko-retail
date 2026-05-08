<?php

require_once __DIR__ . '/../config/database.php';

class Produk {
    private PDO $db;
    private const BATAS_STOK_MENIPIS = 5;

    public function __construct() {
        $this->db = Database::getInstance();
    }


    private function validasiStok(int $stok): void {
        if ($stok < 0) {
            throw new InvalidArgumentException("Stok tidak boleh bernilai negatif/minus.");
        }
    }


    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM produk ORDER BY jenis, nama");
        return $stmt->fetchAll();
    }


    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM produk WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }


    public function tambah(string $nama, string $jenis, int $stok, float $harga): bool {
        $this->validasiStok($stok);

        if (!in_array($jenis, ['Laptop', 'Smartphone'])) {
            throw new InvalidArgumentException("Jenis produk harus 'Laptop' atau 'Smartphone'.");
        }
        if (empty(trim($nama))) {
            throw new InvalidArgumentException("Nama produk tidak boleh kosong.");
        }
        if ($harga <= 0) {
            throw new InvalidArgumentException("Harga harus lebih dari 0.");
        }

        $stmt = $this->db->prepare(
            "INSERT INTO produk (nama, jenis, stok, harga) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$nama, $jenis, $stok, $harga]);
    }

   
    public function updateStok(int $id, int $stokBaru): bool {
        $this->validasiStok($stokBaru);

        $produk = $this->getById($id);
        if (!$produk) {
            throw new RuntimeException("Produk dengan ID $id tidak ditemukan.");
        }

        $stmt = $this->db->prepare("UPDATE produk SET stok = ? WHERE id = ?");
        return $stmt->execute([$stokBaru, $id]);
    }


    public function hapus(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM produk WHERE id = ?");
        return $stmt->execute([$id]);
    }

    
    public function getStokMenipis(): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM produk WHERE stok < ? ORDER BY stok ASC"
        );
        $stmt->execute([self::BATAS_STOK_MENIPIS]);
        return $stmt->fetchAll();
    }


    public function getRingkasanStok(): array {
        $stmt = $this->db->query(
            "SELECT jenis, COUNT(*) as jumlah_produk, SUM(stok) as total_stok, 
                    SUM(stok * harga) as nilai_inventaris
             FROM produk GROUP BY jenis"
        );
        return $stmt->fetchAll();
    }
}