<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/models/Produk.php';
require_once __DIR__ . '/models/Transaksi.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

$produkModel    = new Produk();
$transaksiModel = new Transaksi();

try {
    switch ($action) {

        // ─── PRODUK ───────────────────────────────────────────
        case 'get_produk':
            echo json_encode(['sukses' => true, 'data' => $produkModel->getAll()]);
            break;

        case 'tambah_produk':
            $nama  = trim($_POST['nama'] ?? '');
            $jenis = $_POST['jenis'] ?? '';
            $stok  = (int)($_POST['stok'] ?? 0);
            $harga = (float)($_POST['harga'] ?? 0);

            $produkModel->tambah($nama, $jenis, $stok, $harga);
            echo json_encode(['sukses' => true, 'pesan' => 'Produk berhasil ditambahkan.']);
            break;

        case 'hapus_produk':
            $id = (int)($_POST['id'] ?? 0);
            $produkModel->hapus($id);
            echo json_encode(['sukses' => true, 'pesan' => 'Produk berhasil dihapus.']);
            break;

        // ─── TRANSAKSI ────────────────────────────────────────
        case 'transaksi':
            $produkId   = (int)($_POST['produk_id'] ?? 0);
            $jumlah     = (int)($_POST['jumlah'] ?? 0);
            $keterangan = trim($_POST['keterangan'] ?? '');

            $hasil = $transaksiModel->kurangiStok($produkId, $jumlah, $keterangan);
            echo json_encode(['sukses' => true, 'data' => $hasil]);
            break;

        case 'get_riwayat':
            echo json_encode(['sukses' => true, 'data' => $transaksiModel->getRiwayat()]);
            break;

        // ─── DASHBOARD ────────────────────────────────────────
        case 'dashboard':
            echo json_encode([
                'sukses' => true,
                'data'   => [
                    'ringkasan_stok'  => $produkModel->getRingkasanStok(),
                    'stok_menipis'    => $produkModel->getStokMenipis(),
                    'rekap_transaksi' => $transaksiModel->getRekapPerProduk(),
                ],
            ]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['sukses' => false, 'pesan' => 'Action tidak dikenali.']);
    }
} catch (InvalidArgumentException $e) {
    http_response_code(422);
    echo json_encode(['sukses' => false, 'pesan' => $e->getMessage()]);
} catch (RuntimeException $e) {
    http_response_code(400);
    echo json_encode(['sukses' => false, 'pesan' => $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sukses' => false, 'pesan' => 'Terjadi kesalahan server.']);
}