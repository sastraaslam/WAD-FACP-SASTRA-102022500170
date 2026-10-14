<?php
include 'config.php';

// Tangkap keyword jika ada
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';

// Query pencarian
if (!empty($keyword)) {
    $query = "SELECT * FROM aset_kos 
              WHERE nama_aset LIKE '%$keyword%' 
                 OR lokasi LIKE '%$keyword%' 
                 OR kategori LIKE '%$keyword%' 
              ORDER BY id DESC";
} else {
    $query = "SELECT * FROM aset_kos ORDER BY id DESC";
}

$result = mysqli_query($conn, $query);
$total_aset = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Aset Kos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Sistem Inventaris Aset Kos</h1>
</header>

<div class="container">
    <div class="cards-grid">
        <div class="card">
            <h3>Total Item Aset</h3>
            <p><?= $total_aset; ?> Unit</p>
        </div>
    </div>

    <div class="content-grid">
        <!-- Form Tambah Aset -->
        <div class="panel">
            <h2>Tambah Aset Baru</h2>
            <form action="tambah.php" method="POST">
                <div class="form-group">
                    <label for="nama_aset">Nama Barang/Aset</label>
                    <input type="text" id="nama_aset" name="nama_aset" placeholder="Contoh: Kasur Busa 160x200" required>
                </div>

                <div class="form-group">
                    <label for="lokasi">Lokasi / Kamar</label>
                    <input type="text" id="lokasi" name="lokasi" placeholder="Contoh: Kamar 102 / Dapur" required>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" required>
                        <option value="Mebel">Mebel / Furniture</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Perlengkapan">Perlengkapan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="kondisi">Kondisi Barang</label>
                    <select id="kondisi" name="kondisi" required>
                        <option value="Baik">Baik</option>
                        <option value="Perbaikan">Perlu Perbaikan</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                </div>

                <button type="submit" name="submit" class="btn-submit">Simpan Aset</button>
            </form>
        </div>

        <!-- Tabel & Search Panel -->
        <div class="panel">
            <h2>Daftar Inventaris</h2>

            <!-- FORM PENCARIAN (SEARCH KEYWORD) -->
            <form action="index.php" method="GET" class="search-box">
                <input type="text" name="keyword" placeholder="Cari aset, lokasi, kategori..." value="<?= htmlspecialchars($keyword); ?>">
                <button type="submit" class="btn-search">Cari</button>
                <?php if (!empty($keyword)): ?>
                    <a href="index.php" class="btn-reset">Reset</a>
                <?php endif; ?>
            </form>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Aset</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Kondisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if ($total_aset > 0):
                            while ($row = mysqli_fetch_assoc($result)):
                                $badge_class = strtolower($row['kondisi']);
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><strong><?= htmlspecialchars($row['nama_aset']); ?></strong></td>
                            <td><?= htmlspecialchars($row['lokasi']); ?></td>
                            <td><?= htmlspecialchars($row['kategori']); ?></td>
                            <td>
                                <span class="badge badge-<?= $badge_class; ?>">
                                    <?= htmlspecialchars($row['kondisi']); ?>
                                </span>
                            </td>
                            <!-- Bagian Tabel di index.php -->
                            <td>
                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a> | 
                                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #888;">
                                <?= !empty($keyword) ? 'Aset dengan kata kunci "'.htmlspecialchars($keyword).'" tidak ditemukan.' : 'Belum ada data aset.'; ?>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>