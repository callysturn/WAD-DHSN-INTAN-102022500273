<?php
include "koneksi.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];
$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    header("Location: index.php");
    exit;
}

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
        "UPDATE produk
         SET nama_produk = ?, merek = ?, harga = ?, warna = ?,
             ukuran = ?, stok = ?, berat = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssissiii",
        $nama, $merek, $harga, $warna, $ukuran, $stok, $berat, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    }

    $error = "Produk gagal diperbarui.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - PAW Store</title>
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
            <h1>Edit Produk</h1>
            <p>Perbarui informasi produk yang tersimpan.</p>
        </div>
    </div>

    <?php if (isset($error)) { ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php } ?>

    <div class="product-list" style="padding: 25px;">
        <form method="POST">
            <h4>Informasi Produk</h4>

            <label>Nama Produk</label>
            <input type="text" name="nama_produk"
                value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>

            <label>Merek</label>
            <input type="text" name="merek"
                value="<?= htmlspecialchars($produk['merek']) ?>" required>

            <div class="two-column">
                <div>
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" min="0"
                        value="<?= (int)$produk['harga'] ?>" required>
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" min="0"
                        value="<?= (int)$produk['stok'] ?>" required>
                </div>
            </div>

            <div class="two-column">
                <div>
                    <label>Warna</label>
                    <input type="text" name="warna"
                        value="<?= htmlspecialchars($produk['warna']) ?>" required>
                </div>
                <div>
                    <label>Ukuran</label>
                    <input type="text" name="ukuran"
                        value="<?= htmlspecialchars($produk['ukuran']) ?>" required>
                </div>
            </div>

            <label>Berat (gram)</label>
            <input type="number" name="berat" min="0"
                value="<?= (int)$produk['berat'] ?>" required>

            <div class="modal-footer">
                <a href="index.php">Kembali</a>
                <button type="submit" name="simpan"
                    style="background:#111;color:white;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</main>

</body>
</html>