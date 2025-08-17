<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $id_buku = mysqli_real_escape_string($koneksi, $_POST['id_buku']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $nama_buku = mysqli_real_escape_string($koneksi, $_POST['nama_buku']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $id_penerbit = mysqli_real_escape_string($koneksi, $_POST['id_penerbit']);

    $query = "UPDATE buku SET 
                kategori = '$kategori', 
                nama_buku = '$nama_buku', 
                harga = '$harga', 
                stok = '$stok', 
                id_penerbit = '$id_penerbit' 
              WHERE id_buku = '$id_buku'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
}
?>