<?php
include 'koneksi.php';

$id = $_GET['id'];

$query_buku = "SELECT * FROM buku WHERE id_buku = '$id'";
$hasil_buku = mysqli_query($koneksi, $query_buku);
$buku = mysqli_fetch_assoc($hasil_buku);

$query_penerbit = "SELECT * FROM penerbit";
$hasil_penerbit = mysqli_query($koneksi, $query_penerbit);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku - <?php echo $buku['nama_buku']; ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Formulir Edit Buku</h1>
        <div class="bg-white p-8 rounded-lg shadow-md">
            <form action="proses_edit_buku.php" method="POST">
                <input type="hidden" name="id_buku" value="<?php echo $buku['id_buku']; ?>">
                
                <div class="mb-6">
                    <label for="nama_buku" class="block mb-2 text-sm font-medium text-gray-900">Nama Buku</label>
                    <input type="text" name="nama_buku" value="<?php echo $buku['nama_buku']; ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" required>
                </div>
                <div class="mb-6">
                    <label for="id_penerbit" class="block mb-2 text-sm font-medium text-gray-900">Penerbit</label>
                    <select name="id_penerbit" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" required>
                        <option value="">-- Pilih Penerbit --</option>
                        <?php while ($penerbit = mysqli_fetch_assoc($hasil_penerbit)) {
                            $selected = ($penerbit['id_penerbit'] == $buku['id_penerbit']) ? 'selected' : '';
                            echo "<option value='" . $penerbit['id_penerbit'] . "' $selected>" . $penerbit['nama'] . "</option>";
                        } ?>
                    </select>
                </div>

                <button type="submit" name="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">Update Buku</button>
                <a href="admin.php" class="text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 ml-2">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>