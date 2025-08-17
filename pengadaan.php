<?php
include 'koneksi.php';

$query = "SELECT buku.nama_buku, penerbit.nama AS nama_penerbit, buku.stok 
          FROM buku 
          JOIN penerbit ON buku.id_penerbit = penerbit.id_penerbit
          ORDER BY buku.stok ASC LIMIT 10";
$hasil = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengadaan - UNIBOOKSTORE</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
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
            <li><a href="admin.php" class="block py-2 px-3 text-gray-500 rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-500 focus:outline-none">ADMIN</a></li>
            <li><a href="pengadaan.php" class="block py-2 px-3 text-blue-700 font-bold rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-500 focus:outline-none" aria-current="page">PENGADAAN</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container mx-auto p-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Laporan Pengadaan Buku</h1>
        <p class="text-gray-600 mb-8">Berikut adalah daftar buku yang perlu segera diadakan kembali berdasarkan sisa stok paling sedikit.</p>

        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">Nama Buku</th>
                        <th scope="col" class="px-6 py-3">Nama Penerbit</th>
                        <th scope="col" class="px-6 py-3 text-center">Sisa Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($hasil) > 0): ?>
                        <?php while($buku = mysqli_fetch_assoc($hasil)): ?>
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap"><?php echo $buku['nama_buku']; ?></th>
                            <td class="px-6 py-4"><?php echo $buku['nama_penerbit']; ?></td>
                            <td class="px-6 py-4 text-center font-bold text-red-600"><?php echo $buku['stok']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr class="bg-white border-b"><td colspan="3" class="px-6 py-4 text-center">Semua stok buku masih aman.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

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