<?php
include 'koneksi.php';
$query_penerbit = "SELECT * FROM penerbit";
$hasil_penerbit = mysqli_query($koneksi, $query_penerbit);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku - UNIBOOKSTORE</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Formulir Tambah Buku Baru</h1>
        <div class="bg-white p-8 rounded-lg shadow-md">
            <form action="proses_tambah_buku.php" method="POST">
                <div class="mb-6">
                    <label for="nama_buku" class="block mb-2 text-sm font-medium text-gray-900">Nama Buku</label>
                    <input type="text" name="nama_buku" id="nama_buku" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                </div>
                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    <div>
                        <label for="harga" class="block mb-2 text-sm font-medium text-gray-900">Harga (Rp)</label>
                        <input type="number" name="harga" id="harga" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                    <div>
                        <label for="stok" class="block mb-2 text-sm font-medium text-gray-900">Stok</label>
                        <input type="number" name="stok" id="stok" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="id_penerbit" class="block mb-2 text-sm font-medium text-gray-900">Penerbit</label>
                    <select name="id_penerbit" id="id_penerbit" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                        <option value="" disabled selected>-- Pilih Penerbit --</option>
                        <?php
                        if (mysqli_num_rows($hasil_penerbit) > 0) {
                            while ($penerbit = mysqli_fetch_assoc($hasil_penerbit)) {
                                echo "<option value='" . $penerbit['id_penerbit'] . "'>" . $penerbit['nama'] . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" name="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">Simpan Buku</button>
                <a href="admin.php" class="text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 ml-2">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>