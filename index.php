<?php
include 'koneksi.php';

// Membuat nomor kwitansi otomatis, contoh: RLM-20260709-001
$tgl_sekarang = date('Ymd');
$query_no = mysqli_query($koneksi, "SELECT max(no_kwitansi) as max_kode FROM kwitansi WHERE no_kwitansi LIKE 'RLM-$tgl_sekarang-%'");
$data_no = mysqli_fetch_array($query_no);
$kode_terakhir = $data_no['max_kode'];

if ($kode_terakhir) {
    $no_urut = substr($kode_terakhir, -3);
    $no_urut++;
} else {
    $no_urut = 1;
}
$no_kwitansi_otomatis = "RLM-" . $tgl_sekarang . "-" . sprintf("%03s", $no_urut);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Kwitansi - Rachma Laundry Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .card-header { background: linear-gradient(135deg, #0d6efd, #0b5ed7); }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header text-white p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1">🧺 Rachma Laundry Mart</h3>
                        <small class="text-white-50">Sistem Pembuatan Kwitansi Digital</small>
                    </div>
                    <a href="riwayat.php" class="btn btn-light btn-sm fw-bold">📋 Riwayat Transaksi</a>
                </div>
                
                <div class="card-body p-4">
                    <form action="simpan.php" method="POST">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">No. Kwitansi</label>
                                <input type="text" name="no_kwitansi" class="form-control fw-bold text-danger" value="<?= $no_kwitansi_otomatis; ?>" placeholder="Masukkan No. Kwitansi Manual..." required>
                            </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Sudah Terima Dari (Nama Pelanggan)</label>
                                <input type="text" name="diterima_dari" class="form-control" placeholder="Masukkan nama pelanggan..." required autocomplete="off">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jumlah Uang (Rp)</label>
                                <input type="number" id="jumlah_uang" name="jumlah_uang" class="form-control" placeholder="Contoh: 50000" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Metode Pembayaran</label>
                                <select name="metode_bayar" class="form-select" required>
                                    <option value="Tunai">Tunai</option>
                                    <option value="Transfer Bank">Transfer Bank</option>
                                    <option value="E-Wallet (QRIS)">E-Wallet (QRIS)</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold text-muted">Terbilang (Preview Huruf)</label>
                                <div class="alert alert-secondary fw-italic text-capitalize" id="text_terbilang" style="min-height: 48px;">
                                    Nol Rupiah
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Nama Kasir / Petugas</label>
                                <input type="text" name="nama_kasir" class="form-control" placeholder="Nama Anda..." required>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-secondary px-4">Reset</button>
                            <button type="submit" class="btn btn-primary px-5 fw-bold">Simpan & Cetak 💾</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function konversiTerbilang(angka) {
    const bilangan = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
    angka = Math.abs(angka);
    
    if (angka < 12) return " " + bilangan[angka];
    if (angka < 20) return konversiTerbilang(angka - 10) + " Belas";
    if (angka < 100) return konversiTerbilang(Math.floor(angka / 10)) + " Puluh" + konversiTerbilang(angka % 10);
    if (angka < 200) return " Seratus" + konversiTerbilang(angka - 100);
    if (angka < 1000) return konversiTerbilang(Math.floor(angka / 100)) + " Ratus" + konversiTerbilang(angka % 100);
    if (angka < 2000) return " Seribu" + konversiTerbilang(angka - 1000);
    if (angka < 1000000) return konversiTerbilang(Math.floor(angka / 1000)) + " Ribu" + konversiTerbilang(angka % 1000);
    if (angka < 1000000000) return konversiTerbilang(Math.floor(angka / 1000000)) + " Juta" + konversiTerbilang(angka % 1000000);
    if (angka < 1000000000000) return konversiTerbilang(Math.floor(angka / 1000000000)) + " Milyar" + konversiTerbilang(angka % 1000000000);
    return "";
}

document.getElementById('jumlah_uang').addEventListener('input', function() {
    let nilai = this.value;
    let hasilTerbilang = document.getElementById('text_terbilang');
    
    if (nilai === "" || nilai == 0) {
        hasilTerbilang.innerText = "Nol Rupiah";
    } else {
        hasilTerbilang.innerText = konversiTerbilang(parseInt(nilai)) + " Rupiah";
    }
});
</script>

</body>
</html>