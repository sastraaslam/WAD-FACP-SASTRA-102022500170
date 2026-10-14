<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $nama_aset = mysqli_real_escape_string($conn, $_POST['nama_aset']);
    $lokasi    = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kondisi   = mysqli_real_escape_string($conn, $_POST['kondisi']);

    $query = "INSERT INTO aset_kos (nama_aset, lokasi, kategori, kondisi) 
              VALUES ('$nama_aset', '$lokasi', '$kategori', '$kondisi')";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>