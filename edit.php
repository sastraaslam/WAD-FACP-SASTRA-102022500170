<?php
include 'config.php';

// 1. Ambil data aset berdasarkan ID dari URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT * FROM aset_kos WHERE id = '$id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$data = mysqli_fetch_assoc($result);

// 2. Proses simpan perubahan data (UPDATE)
if (isset($_POST['update'])) {
    $nama_aset = mysqli_real_escape_string($conn, $_POST['nama_aset']);
    $lokasi    = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kondisi   = mysqli_real_escape_string($conn, $_POST['kondisi']);

    $update_query = "UPDATE aset_kos SET 
                      nama_aset = '$nama_aset', 
                      lokasi = '$lokasi', 
                      kategori = '$kategori', 
                      kondisi = '$kondisi' 
                    WHERE id = '$id'";

    if (mysqli_query($conn, $update_query)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aset Kos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Sistem Inventaris Aset Kos</h1>
</header>

<div class="container" style="max-width: 600px;">
    <div class="panel">
        <h2>Edit Aset Barang</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="nama_aset">Nama Barang/Aset</label>
                <input type="text" id="nama_aset" name="nama_aset" value="<?= htmlspecialchars($data['nama_aset']); ?>" required>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi / Kamar</label>
                <input type="text" id="lokasi" name="lokasi" value="<?= htmlspecialchars($data['lokasi']); ?>" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="Mebel" <?= $data['kategori'] == 'Mebel' ? 'selected' : ''; ?>>Mebel / Furniture</option>
                    <option value="Elektronik" <?= $data['kategori'] == 'Elektronik' ? 'selected' : ''; ?>>Elektronik</option>
                    <option value="Perlengkapan" <?= $data['kategori'] == 'Perlengkapan' ? 'selected' : ''; ?>>Perlengkapan</option>
                </select>
            </div>

            <div class="form-group">
                <label for="kondisi">Kondisi Barang</label>
                <select id="kondisi" name="kondisi" required>
                    <option value="Baik" <?= $data['kondisi'] == 'Baik' ? 'selected' : ''; ?>>Baik</option>
                    <option value="Perbaikan" <?= $data['kondisi'] == 'Perbaikan' ? 'selected' : ''; ?>>Perlu Perbaikan</option>
                    <option value="Rusak" <?= $data['kondisi'] == 'Rusak' ? 'selected' : ''; ?>>Rusak</option>
                </select>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
                <a href="index.php" class="btn-reset" style="text-align: center; text-decoration: none; justify-content: center;">Batal</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>