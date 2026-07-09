<?php
include 'koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM kwitansi ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Rachma Laundry Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0">🧺 Data Riwayat Kwitansi - Rachma Laundry Mart</h4>
            <a href="index.php" class="btn btn-light btn-sm fw-bold">+ Buat Kwitansi Baru</a>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No. Kwitansi</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Total Uang</th>
                            <th>Metode</th>
                            <th>Kasir</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($query) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td class="fw-bold text-danger"><?= $row['no_kwitansi']; ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                    <td><?= ucwords($row['diterima_dari']); ?></td>
                                    <td>Rp <?= number_format($row['jumlah_uang'], 0, ',', '.'); ?></td>
                                    <td><span class="badge bg-secondary"><?= $row['metode_bayar']; ?></span></td>
                                    <td><?= $row['nama_kasir']; ?></td>
                                    <td class="text-center">
                                        <a href="cetak.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm">🖨️ Cetak / View</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data kwitansi laundry.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>