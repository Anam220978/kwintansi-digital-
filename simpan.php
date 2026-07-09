<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $no_kwitansi   = mysqli_real_escape_string($koneksi, $_POST['no_kwitansi']);
    $tanggal       = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $diterima_dari = mysqli_real_escape_string($koneksi, $_POST['diterima_dari']);
    $jumlah_uang   = mysqli_real_escape_string($koneksi, $_POST['jumlah_uang']);
    $metode_bayar  = mysqli_real_escape_string($koneksi, $_POST['metode_bayar']);
    $nama_kasir    = mysqli_real_escape_string($koneksi, $_POST['nama_kasir']);

    if (!empty($no_kwitansi) && !empty($tanggal) && !empty($diterima_dari) && !empty($jumlah_uang)) {
        
        // Cek dulu ke database, apakah nomor kwitansi ini sudah pernah terpakai?
        $cek_duplikat = mysqli_query($koneksi, "SELECT no_kwitansi FROM kwitansi WHERE no_kwitansi = '$no_kwitansi'");
        
        if (mysqli_num_rows($cek_duplikat) > 0) {
            // Jika nomor sudah ada, tampilkan alert ramah (tidak crash)
            echo "<script>
                    alert('Gagal Simpan! No. Kwitansi ($no_kwitansi) sudah terdaftar. Silakan gunakan nomor lain.');
                    window.history.back();
                  </script>";
            exit();
        }

        // Jika aman (tidak duplikat), baru jalankan query INSERT
        $query = "INSERT INTO kwitansi (no_kwitansi, tanggal, diterima_dari, jumlah_uang, metode_bayar, nama_kasir) 
                  VALUES ('$no_kwitansi', '$tanggal', '$diterima_dari', '$jumlah_uang', '$metode_bayar', '$nama_kasir')";

        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                    alert('Data Kwitansi Rachma Laundry Mart Berhasil Disimpan!');
                    window.location.href='riwayat.php'; 
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');
                    window.history.back();
                  </script>";
        }

    } else {
        echo "<script>
                alert('Mohon lengkapi semua data!');
                window.history.back();
              </script>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>