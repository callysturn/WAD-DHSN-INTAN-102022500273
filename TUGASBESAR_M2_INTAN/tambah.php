<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama_produk']);
    $merek = trim($_POST['merek']);
    $harga = (int) $_POST['harga'];
    $warna = trim($_POST['warna']);
    $ukuran = trim($_POST['ukuran']);
    $stok = (int) $_POST['stok'];
    $berat = (int) $_POST['berat'];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO produk
        (nama_produk, merek, harga, warna, ukuran, stok, berat)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssissii",
        $nama,
        $merek,
        $harga,
        $warna,
        $ukuran,
        $stok,
        $berat
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Produk gagal ditambahkan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - PAW Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div>
        <h2>PAW Store</h2>
        <p>Product Catalog</p>
    </div>
    <span>Admin</span>
</header>

<main>
    <div class="page-header">
        <div>
            <h1>Tambah Produk</h1>
            <p>Masukkan informasi produk baru.</p>
        </div>
    </div>

    <?php if (isset($error)) { ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php } ?>

    <div class="product-list" style="padding: 25px;">
        <form method="POST">
            <h4>Informasi Produk</h4>

            <label>Nama Produk</label>
            <input type="text" name="nama_produk" required>

            <label>Merek</label>
            <input type="text" name="merek" required>

            <div class="two-column">
                <div>
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" min="0" required>
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" min="0" required>
                </div>
            </div>

            <div class="two-column">
                <div>
                    <label>Warna</label>
                    <input type="text" name="warna" required>
                </div>
                <div>
                    <label>Ukuran</label>
                    <input type="text" name="ukuran" required>
                </div>
            </div>

            <label>Berat (gram)</label>
            <input type="number" name="berat" min="0" required>

            <div class="modal-footer">
                <a href="index.php">Kembali</a>
                <button type="submit" name="simpan"
                    style="background:#111;color:white;">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</main>

</body>
</html>