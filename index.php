<?php
include 'koneksi.php'; //kalo pake require suka error jadi pake include dicobain nya
$query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan sederhana</title>
    <style>
        body { font-family: sans-serif; background: #121212; color: #e0e0e0; margin: 40px; }
        .container { max-width: 850px; margin: auto; background: #1e1e1e; padding: 25px; border-radius: 8px; }
        h2 { margin-top: 0; color: #ffffff; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #333; text-align: left; }
        th { background: #2a2a2a; color: #fff; }
        .btn { padding: 7px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; display: inline-block; }
        .btn-tambah { background: #2ecc71; color: #000; font-weight: bold; }
        .btn-edit { background: #f1c40f; color: #000; }
        .btn-hapus { background: #e74c3c; color: #fff; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Daftar Koleksi Buku Peprustakaan</h2>
        <a href="tambah.php" class="btn btn-tambah">+ Tambah buku baru</a>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Edisi</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['judul']); ?></td>
                    <td><?= htmlspecialchars($row['penulis']); ?></td>
                    <td><?= htmlspecialchars($row['edisi']); ?></td>
                    <td><?= $row['stok']; ?> pcs</td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div> 
</body>
</html>