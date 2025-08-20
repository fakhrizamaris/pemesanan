<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pemesanan - Sistem Pemesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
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

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
        }

        .form-label {
            font-weight: 600;
            color: #1c1c1cff;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-plus me-2"></i>
                            Tambah Pemesanan Baru
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger">
                                <?= $error ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="simpan.php">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama_pemesanan" class="form-label">
                                            <i class="fas fa-user me-2"></i>Nama Pemesan
                                        </label>
                                        <input type="text" class="form-control" id="nama_pemesanan" name="nama_pemesanan" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email_pemesanan" class="form-label">
                                            <i class="fas fa-envelope me-2"></i>Email
                                        </label>
                                        <input type="email" class="form-control" id="email_pemesanan" name="email_pemesanan" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="phone_pemesan" class="form-label">
                                            <i class="fas fa-phone me-2"></i>Nomor Telepon
                                        </label>
                                        <input type="tel" class="form-control" id="phone_pemesan" name="phone_pemesan" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="jlh_paket" class="form-label">
                                            <i class="fas fa-boxes me-2"></i>Jumlah Paket
                                        </label>
                                        <input type="number" class="form-control" id="jlh_paket" name="jlh_paket" min="1" required onchange="calculateTotal()">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="alamat_pemesan" class="form-label">
                                    <i class="fas fa-map-marker-alt me-2"></i>Alamat
                                </label>
                                <textarea class="form-control" id="alamat_pemesan" name="alamat_pemesan" rows="3" required></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="jenis_paket" class="form-label">
                                            <i class="fas fa-tag me-2"></i>Jenis Paket
                                        </label>
                                        <select class="form-select" id="jenis_paket" name="jenis_paket" required onchange="calculateTotal()">
                                            <option value="">-- Pilih Jenis Paket --</option>
                                            <option value="premium" data-harga="500000">Premium - Rp 500.000</option>
                                            <option value="standart" data-harga="300000">Standart - Rp 300.000</option>
                                            <option value="hemat" data-harga="150000">Hemat - Rp 150.000</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="total_bayar" class="form-label">
                                            <i class="fas fa-money-bill me-2"></i>Total Bayar
                                        </label>
                                        <input type="number" class="form-control" id="total_bayar" name="total_bayar" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Simpan
                                </button>
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function calculateTotal() {
            const jlhPaket = document.getElementById('jlh_paket').value;
            const jenisPaket = document.getElementById('jenis_paket');
            const totalBayar = document.getElementById('total_bayar');

            if (jlhPaket && jenisPaket.value) {
                const hargaPerPaket = jenisPaket.options[jenisPaket.selectedIndex].dataset.harga;
                const total = parseInt(jlhPaket) * parseInt(hargaPerPaket);
                totalBayar.value = total;
            } else {
                totalBayar.value = '';
            }
        }
    </script>
</body>

</html>