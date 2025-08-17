<?php
session_start();

include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama_buku = mysqli_real_escape_string($koneksi, $_POST['nama_buku']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $id_penerbit = mysqli_real_escape_string($koneksi, $_POST['id_penerbit']);

    $prefix = 'BK';
    $query_id = "SELECT MAX(id_buku) as id_terakhir FROM buku WHERE id_buku LIKE '$prefix%'";
    $hasil_id = mysqli_query($koneksi, $query_id);
    $data_id = mysqli_fetch_assoc($hasil_id);
    $id_terakhir = $data_id['id_terakhir'];

    $nomor_urut = 0;
    if ($id_terakhir) {
        $nomor_terakhir = (int) substr($id_terakhir, 2);
        $nomor_urut = $nomor_terakhir + 1;
    } else {
        $nomor_urut = 1001;
    }
    
    $id_buku_baru = $prefix . str_pad($nomor_urut, 4, '0', STR_PAD_LEFT);

    $query_insert = "INSERT INTO buku (id_buku, nama_buku, harga, stok, id_penerbit) 
                     VALUES ('$id_buku_baru', '$nama_buku', '$harga', '$stok', '$id_penerbit')";

    if (mysqli_query($koneksi, $query_insert)) {
        $_SESSION['pesan'] = "Data buku '$nama_buku' berhasil ditambahkan!";
        
        header("Location: admin.php");
        exit();
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($koneksi);
    }
}
?>