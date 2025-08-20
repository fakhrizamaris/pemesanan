<?php
require_once 'koneksi.php';

// Ambil semua data pemesanan
try {
    $stmt = $pdo->query("SELECT * FROM pemesanan");
    $data_pemesanan = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pemesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {

            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            margin-top: 30px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .card-header {
            /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
            color: black;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #3a3242ff 100%);
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #fc4a1a 0%, #f7b733 100%);
            border: none;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead th {
            /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
            color: black;
            border: none;
        }

        .badge {
            font-size: 0.8em;
            padding: 5px 10px;
        }

        .badge-premium {
            background: linear-gradient(135deg, #ffecd2 0%, #e72828ff 100%);
            color: #333;
        }

        .badge-standart {
            background: linear-gradient(135deg, #a8edea 0%, #d9e62eff 100%);
            color: #333;
        }

        .badge-hemat {
            background: linear-gradient(135deg, #d299c2 0%, #25f425ff 100%);
            color: #333;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Sistem Pemesanan
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <a href="form-input.php" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tambah Pemesanan Baru
                            </a>
                        </div>

                        <?php if (count($data_pemesanan) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama Pemesan</th>
                                            <th>Email</th>
                                            <th>Telepon</th>
                                            <th>Alamat</th>
                                            <th>Jumlah</th>
                                            <th>Jenis Paket</th>
                                            <th>Total Bayar</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($data_pemesanan as $row): ?>
                                            <tr>
                                                <td><?= $row['id'] ?></td>
                                                <td><?= htmlspecialchars($row['nama_pemesanan']) ?></td>
                                                <td><?= htmlspecialchars($row['email_pemesanan']) ?></td>
                                                <td><?= htmlspecialchars($row['phone_pemesan']) ?></td>
                                                <td><?= htmlspecialchars(substr($row['alamat_pemesan'], 0, 50)) ?>...</td>
                                                <td><?= $row['jlh_paket'] ?></td>
                                                <td>
                                                    <?php
                                                    $jenis = $row['jenis_paket'];
                                                    $class = "badge-$jenis";
                                                    ?>
                                                    <span class="badge <?= $class ?>"><?= ucfirst($jenis) ?></span>
                                                </td>
                                                <td><?= formatRupiah($row['total_bayar']) ?></td>
                                                <td><?= formatTanggal($row['tgl_pemesanan']) ?></td>
                                                <td>
                                                    <a href="edit-data.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="hapus-data.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-inbox fa-5x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum ada data pemesanan</h5>
                                <p class="text-muted">Silakan tambah pemesanan baru untuk memulai</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>