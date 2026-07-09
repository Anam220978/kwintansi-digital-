<?php
include 'koneksi.php';

// Mengambil ID kwitansi dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID Kwitansi tidak ditemukan!'); window.location.href='riwayat.php';</script>";
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = mysqli_query($koneksi, "SELECT * FROM kwitansi WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan di database
if (!$data) {
    echo "<script>alert('Data kwitansi tidak ditemukan!'); window.location.href='riwayat.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi #<?= $data['no_kwitansi']; ?> - Rachma Laundry Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff; font-family: 'Courier New', Courier, monospace; color: #000; }
        .receipt-box { max-width: 800px; margin: auto; padding: 30px; border: 2px dashed #111; background: #fff; }
        .line { border-top: 1px dashed #111; margin: 15px 0; }
        .amount-box { font-size: 20px; font-weight: bold; background-color: #f2f2f2; padding: 10px 20px; border: 1px solid #111; display: inline-block; }
        .terbilang-text { font-style: italic; background: #fafafa; padding: 10px; border-radius: 5px; min-height: 40px; border-left: 4px solid #0d6efd; }
        
        /* Pengaturan khusus saat cetak/print kertas */
        @media print {
            body { background: #fff; padding: 0; margin: 0; }
            .receipt-box { border: none; padding: 10px; width: 100%; }
            .btn-print-group { display: none !important; }
        }
    </style>
</head>
<body>

<div class="container my-4">
    <div class="d-flex justify-content-between max-width-800 mx-auto mb-3 btn-print-group" style="max-width: 800px;">
        <a href="riwayat.php" class="btn btn-secondary">⬅️ Kembali ke Riwayat</a>
        <button onclick="window.print()" class="btn btn-primary fw-bold">🖨️ Cetak Kwitansi</button>
    </div>

    <div class="receipt-box shadow-sm">
        <div class="row align-items-center">
            <div class="col-sm-7">
                <h2 class="mb-0 fw-bold text-uppercase">Rachma Laundry Mart</h2>
                <p class="mb-0 small text-muted">Jasa Cuci Kilat, Bersih, & Wangi Profesional</p>
                <p class="mb-0 small text-muted">Telp: 0857-1298-7757 | Depok, Indonesia</p>
            </div>
            <div class="col-sm-5 text-sm-end mt-3 mt-sm-0">
                <h4 class="text-danger fw-bold mb-1">KWITANSI DIGITAL</h4>
                <div class="small"><b>No:</b> <?= $data['no_kwitansi']; ?></div>
                <div class="small"><b>Tanggal:</b> <?= date('d F Y', strtotime($data['tanggal'])); ?></div>
            </div>
        </div>

        <div class="line"></div>

        <div class="row my-3 g-3">
            <div class="col-3 text-muted">Sudah Terima Dari</div>
            <div class="col-9 fw-bold text-uppercase">: <?= $data['diterima_dari']; ?></div>

            <div class="col-3 text-muted">Banyaknya Uang</div>
            <div class="col-9">
                <div class="terbilang-text text-capitalize">
                    : **<?= terbilang($data['jumlah_uang']); ?> Rupiah**
                </div>
            </div>

            <div class="col-3 text-muted">Metode Pembayaran</div>
            <div class="col-9">: <?= $data['metode_bayar']; ?></div>
        </div>

        <div class="line"></div>

        <div class="row align-items-center mt-4">
            <div class="col-6">
                <div class="amount-box">
                    RP. <?= number_format($data['jumlah_uang'], 0, ',', '.'); ?>,-
                </div>
            </div>
            <div class="col-6 text-end">
                <div class="pe-4">
                    <p class="mb-5">Kasir/Petugas,</p>
                    <p class="fw-bold text-decoration-underline mb-0"><?= ucwords($data['nama_kasir']); ?></p>
                    <small class="text-muted">Rachma Laundry Mart</small>
                </div>
            </div>
        </div>

        <div class="line mt-4"></div>
        <div class="text-center text-muted small">
            * Terima kasih telah mempercayakan pakaian Anda pada kami *
        </div>
    </div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', (event) => {
        // Beri jeda sedikit agar CSS render sempurna baru print dialog muncul
        setTimeout(() => {
            window.print();
        }, 500);
    });
</script>

</body>
</html>