<?php
// [DIUBAH] Mulai session di baris paling atas untuk menangkap pesan
session_start();

include 'koneksi.php';

$query_buku = "SELECT buku.*, penerbit.nama AS nama_penerbit 
               FROM buku 
               JOIN penerbit ON buku.id_penerbit = penerbit.id_penerbit 
               ORDER BY buku.id_buku";
$hasil_buku = mysqli_query($koneksi, $query_buku);

$query_penerbit = "SELECT * FROM penerbit ORDER BY id_penerbit";
$hasil_penerbit = mysqli_query($koneksi, $query_penerbit);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIBOOKSTORE - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">

    <nav class="bg-gray-800 shadow-md">
      <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">

        <a href="index.php" class="flex items-center space-x-3">
            <span class="self-center text-2xl font-semibold whitespace-nowrap text-white">UNIBOOKSTORE</span>
        </a>

        <button data-collapse-toggle="navbar-default" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-400 rounded-lg md:hidden hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" aria-controls="navbar-default" aria-expanded="false">
            <span class="sr-only">Buka menu utama</span>
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
            </svg>
        </button>

        <div class="hidden w-full md:block md:w-auto" id="navbar-default">
          <ul class="font-medium flex flex-col p-2 md:p-0 mt-4 rounded-lg bg-white md:bg-transparent md:flex-row md:space-x-1 md:mt-0">
            <li><a href="index.php" class="block py-2 px-3 text-gray-500 rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-500 focus:outline-none">HOME</a></li>
            <li><a href="admin.php" class="block py-2 px-3 text-blue-700 font-bold rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-500 focus:outline-none" aria-current="page">ADMIN</a></li>
            <li><a href="pengadaan.php" class="block py-2 px-3 text-gray-500 rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-500 focus:outline-none">PENGADAAN</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <main class="flex-grow">
        <div class="container mx-auto p-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-8">Halaman Pengelolaan Data</h1>

            <?php if (isset($_SESSION['pesan'])): ?>
            <div id="alert-sukses" class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50" role="alert">
                <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                </svg>
                <span class="sr-only">Info</span>
                <div class="ms-3 text-sm font-medium">
                    <?php 
                        echo $_SESSION['pesan']; 
                        unset($_SESSION['pesan']); // Hapus pesan agar tidak muncul lagi
                    ?>
                </div>
                <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8" data-dismiss-target="#alert-sukses" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                </button>
            </div>
            <?php endif; ?>
            <div class="mb-12">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-semibold text-gray-700">Data Buku</h2>
                    <a href="tambah_buku.php" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">Tambah Buku</a>
                </div>
                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3">ID</th>
                                <th scope="col" class="px-6 py-3">Nama Buku</th>
                                <th scope="col" class="px-6 py-3">Harga</th>
                                <th scope="col" class="px-6 py-3">Stok</th>
                                <th scope="col" class="px-6 py-3">Penerbit</th>
                                <th scope="col" class="px-6 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($buku = mysqli_fetch_assoc($hasil_buku)): ?>
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900"><?php echo $buku['id_buku']; ?></td>
                                <td class="px-6 py-4"><?php echo $buku['nama_buku']; ?></td>
                                <td class="px-6 py-4">Rp <?php echo number_format($buku['harga']); ?></td>
                                <td class="px-6 py-4"><?php echo $buku['stok']; ?></td>
                                <td class="px-6 py-4"><?php echo $buku['nama_penerbit']; ?></td>
                                <td class="px-6 py-4">
                                    <a href="edit_buku.php?id=<?php echo $buku['id_buku']; ?>" class="font-medium text-blue-600 hover:underline mr-3">Edit</a>
                                    <a href="hapus_buku.php?id=<?php echo $buku['id_buku']; ?>" class="font-medium text-red-600 hover:underline" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
             </div>
    </main>

    <footer class="bg-gray-800 shadow">
        <div class="w-full mx-auto max-w-screen-xl p-4 text-center">
            <span class="text-sm text-gray-400">
                © <?php echo date("Y"); ?> UNIBOOKSTORE. Dibuat oleh Raihan Ramadhan.
            </span>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>
</html>