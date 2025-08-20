<?php
require_once 'koneksi.php';

// Proses hapus data
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM pemesanan WHERE id = ?");
        $stmt->execute([$id]);
        echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}

// Ambil semua data pemesanan
try {
    $stmt = $pdo->query("SELECT * FROM pemesanan ORDER BY tgl_pemesanan DESC");
    $data_pemesanan = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
