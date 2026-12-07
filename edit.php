<?php   

    include 'koneksi.php';

    $id = (int) $_GET['id'];
    $result = mysqli_query($koneksi, "SELECT * FROM buku WHERE id = $id");
    $data = mysqli_fetch_assoc($result);

    if(!$data) {
        header("location: index.php");
        exit;
    }

    if(isset($_POST['update'])){
       $judul   = $_POST['judul'];
        $penulis = $_POST['penulis'];
        $edisi   = $_POST['edisi'];
        $stok    = (int) $_POST['stok'];

        $stmt = mysqli_prepare($koneksi, "UPDATE buku SET judul = ?, penulis = ?, edisi = ?, stok = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssii", $judul, $penulis, $edisi, $stok, $id);
        mysqli_stmt_execute($stmt);

        header("Location: index.php");
        exit; 
    }

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <style>
        body { font-family: sans-serif; background: #121212; color: #e0e0e0; margin: 40px; }
        .container { max-width: 450px; margin: auto; background: #1e1e1e; padding: 25px; border-radius: 8px; }
        label { display: block; margin-top: 12px; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; box-sizing: border-box; background: #2a2a2a; border: 1px solid #444; color: #fff; border-radius: 4px; }
        button { margin-top: 20px; padding: 10px 16px; background: #f1c40f; border: none; font-weight: bold; border-radius: 4px; cursor: pointer; }
        a { color: #aaa; margin-left: 10px; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Data & Stok Buku</h2>
    <form method="POST">
        <label>Judul Buku</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']); ?>" required>

        <label>Penulis</label>
        <input type="text" name="penulis" value="<?= htmlspecialchars($data['penulis']); ?>" required>

        <label>Edisi Buku</label>
        <input type="text" name="edisi" value="<?= htmlspecialchars($data['edisi']); ?>" required>

        <label>Jumlah Stok</label>
        <input type="number" name="stok" min="0" value="<?= $data['stok']; ?>" required>

        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="index.php">Batal</a>
    </form>
</div>
</body>
</html>