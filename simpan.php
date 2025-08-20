<?php
require_once 'koneksi.php';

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
        $stmt = $pdo->prepare("INSERT INTO pemesanan (nama_pemesanan, email_pemesanan, phone_pemesan, alamat_pemesan, jlh_paket, jenis_paket, total_bayar) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nama_pemesanan, $email_pemesanan, $phone_pemesan, $alamat_pemesan, $jlh_paket, $jenis_paket, $total_bayar]);

        echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
