<?php
require_once 'koneksi.php';

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Ambil data berdasarkan ID
try {
    $stmt = $pdo->prepare("SELECT * FROM pemesanan WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();

    if (!$data) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
        exit;
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Proses form ketika di-submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pemesanan = $_POST['nama_pemesanan'];
    $email_pemesanan = $_POST['email_pemesanan'];
    $phone_pemesan = $_POST['phone_pemesan'];
    $alamat_pemesan = $_POST['alamat_pemesan'];
    $jlh_paket = $_POST['jlh_paket'];
    $jenis_paket = $_POST['jenis_paket'];
    $total_bayar = $_POST['total_bayar'];

    try {
        $stmt = $pdo->prepare("UPDATE pemesanan SET nama_pemesanan=?, email_pemesanan=?, phone_pemesan=?, alamat_pemesan=?, jlh_paket=?, jenis_paket=?, total_bayar=? WHERE id=?");
        $stmt->execute([$nama_pemesanan, $email_pemesanan, $phone_pemesan, $alamat_pemesan, $jlh_paket, $jenis_paket, $total_bayar, $id]);

        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
