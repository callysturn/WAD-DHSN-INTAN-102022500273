<?php
include "koneksi.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    $nama = trim($_POST["nama_produk"] ?? "");
    $merek = trim($_POST["merek"] ?? "");
    $harga = (int)($_POST["harga"] ?? 0);
    $warna = trim($_POST["warna"] ?? "");
    $ukuran = trim($_POST["ukuran"] ?? "");
    $stok = (int)($_POST["stok"] ?? 0);
    $berat = (int)($_POST["berat"] ?? 0);

    if ($nama !== "" && $merek !== "" && $warna !== ""
        && $ukuran !== "" && $harga >= 0 && $stok >= 0 && $berat >= 0) {

        if ($id > 0) {
            $stmt = mysqli_prepare($conn,
                "UPDATE produk SET nama_produk=?, merek=?, harga=?,
                 warna=?, ukuran=?, stok=?, berat=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssissiii",
                $nama, $merek, $harga, $warna, $ukuran, $stok, $berat, $id);
        } else {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO produk
                (nama_produk, merek, harga, warna, ukuran, stok, berat)
                VALUES (?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssissii",
                $nama, $merek, $harga, $warna, $ukuran, $stok, $berat);
        }

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        }

        $error = "Data produk gagal disimpan.";
    } else {
        $error = "Mohon isi semua data dengan benar.";
    }
}

$query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
$daftarProduk = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAW Store | Product Catalog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
    <a href="index.php" class="brand">
        <span class="brand-icon">P</span>
        <span>
            <strong>PAW Store</strong>
            <small>PRODUCT CATALOG</small>
        </span>
    </a>
    <div class="admin"><span class="admin-dot">A</span> Admin</div>
</header>

<main class="container">
    <section class="page-heading">
        <div>
            <p class="eyebrow">YOUR STORE, YOUR STYLE</p>
            <h1>Katalog Produk<span>.</span></h1>
            <p class="subtitle">Kelola produk tokomu dengan lebih mudah.</p>
        </div>
        <button class="btn btn-primary" onclick="openAddModal()">
            <span>＋</span> Add Item
        </button>
    </section>

    <?php if ($error !== "") { ?>
        <p class="notice"><?= htmlspecialchars($error) ?></p>
    <?php } ?>

    <section class="toolbar">
        <div class="search-box">
            <span>⌕</span>
            <input id="searchInput" type="search"
                   placeholder="Cari nama produk atau merek...">
        </div>
        <span class="product-count">
            Total <strong><?= count($daftarProduk) ?></strong> produk
        </span>
    </section>

    <section class="catalog">
        <div class="catalog-heading">
            <span>PRODUK</span>
            <span>DETAIL PRODUK</span>
            <span>STOK</span>
            <span>AKSI</span>
        </div>

        <?php foreach ($daftarProduk as $p) { ?>
        <article class="product-row"
            data-search="<?= htmlspecialchars(strtolower($p['nama_produk'].' '.$p['merek'].' '.$p['warna'].' '.$p['ukuran']), ENT_QUOTES) ?>">

            <div class="product-identity">
                <div class="product-thumb">
                    <?= htmlspecialchars(strtoupper(substr($p['nama_produk'], 0, 1))) ?>
                </div>
                <div>
                    <h3><?= htmlspecialchars($p['nama_produk']) ?></h3>
                    <p><?= htmlspecialchars($p['merek']) ?> ·
                       <?= htmlspecialchars($p['warna']) ?> ·
                       <?= htmlspecialchars($p['ukuran']) ?></p>
                    <strong class="price">Rp<?= number_format($p['harga'], 0, ',', '.') ?></strong>
                </div>
            </div>

            <div class="product-detail">
                <small>BERAT</small>
                <span><?= (int)$p['berat'] ?> gram</span>
            </div>

            <div>
                <span class="stock-pill <?= (int)$p['stok'] <= 5 ? 'low-stock' : '' ?>">
                    <?= (int)$p['stok'] ?> unit
                </span>
            </div>

            <div class="row-actions">
                <button class="btn-edit"
                    onclick="openEditModal(this)"
                    data-id="<?= (int)$p['id'] ?>"
                    data-nama="<?= htmlspecialchars($p['nama_produk'], ENT_QUOTES) ?>"
                    data-merek="<?= htmlspecialchars($p['merek'], ENT_QUOTES) ?>"
                    data-harga="<?= (int)$p['harga'] ?>"
                    data-warna="<?= htmlspecialchars($p['warna'], ENT_QUOTES) ?>"
                    data-ukuran="<?= htmlspecialchars($p['ukuran'], ENT_QUOTES) ?>"
                    data-stok="<?= (int)$p['stok'] ?>"
                    data-berat="<?= (int)$p['berat'] ?>">
                    Edit
                </button>
                <a class="btn-delete"
                   href="hapus.php?id=<?= (int)$p['id'] ?>"
                   onclick="return confirm('Yakin ingin menghapus produk ini?')"
                   aria-label="Hapus produk">×</a>
            </div>
        </article>
        <?php } ?>

        <p id="emptySearch" class="empty-state" hidden>
            Produk tidak ditemukan. Coba kata kunci lain.
        </p>

        <?php if (count($daftarProduk) === 0) { ?>
            <div class="empty-state">
                <div class="empty-icon">♡</div>
                <h3>Belum ada produk</h3>
                <p>Yuk, tambahkan produk pertamamu ke PAW Store.</p>
                <button class="btn btn-primary" onclick="openAddModal()">
                    + Tambah Produk
                </button>
            </div>
        <?php } ?>
    </section>

    <p class="footer-note">PAW Store <span>·</span> Manage your products with care.</p>
</main>

<!-- MODAL TAMBAH / EDIT -->
<div class="modal-overlay" id="productModal"
     onclick="closeModalOutside(event)">
    <section class="modal" role="dialog" aria-modal="true"
             aria-labelledby="modalTitle">
        <div class="modal-heading">
            <div class="modal-symbol" id="modalSymbol">＋</div>
            <div class="modal-title">
                <h2 id="modalTitle">Tambah Produk</h2>
                <p id="modalSubtitle">Masukkan informasi produk baru.</p>
            </div>
            <button type="button" class="close-modal"
                    onclick="closeModal()" aria-label="Tutup">×</button>
        </div>

        <form method="POST" id="productForm">
            <input type="hidden" name="id" id="productId" value="">

            <h4>Informasi Produk</h4>

            <label for="nama">Nama Produk</label>
            <input id="nama" name="nama_produk" type="text"
                   placeholder="Contoh: Kaos Basic" required maxlength="100">

            <label for="merek">Merek</label>
            <input id="merek" name="merek" type="text"
                   placeholder="Contoh: Nike" required maxlength="100">

            <div class="form-grid">
                <div>
                    <label for="harga">Harga (Rp)</label>
                    <input id="harga" name="harga" type="number"
                           min="0" placeholder="150000" required>
                </div>
                <div>
                    <label for="stok">Stok</label>
                    <input id="stok" name="stok" type="number"
                           min="0" placeholder="10" required>
                </div>
                <div>
                    <label for="warna">Warna</label>
                    <input id="warna" name="warna" type="text"
                           placeholder="Hitam" required maxlength="50">
                </div>
                <div>
                    <label for="ukuran">Ukuran</label>
                    <input id="ukuran" name="ukuran" type="text"
                           placeholder="M / 42" required maxlength="20">
                </div>
            </div>

            <label for="berat">Berat (gram)</label>
            <input id="berat" name="berat" type="number"
                   min="0" placeholder="200" required>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                        onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary" id="saveButton">
                    Simpan Produk
                </button>
            </div>
        </form>
    </section>
</div>

<script>
const modal = document.getElementById("productModal");
const form = document.getElementById("productForm");

function openAddModal() {
    form.reset();
    document.getElementById("productId").value = "";
    document.getElementById("modalTitle").textContent = "Tambah Produk";
    document.getElementById("modalSubtitle").textContent =
        "Masukkan informasi produk baru.";
    document.getElementById("modalSymbol").textContent = "＋";
    document.getElementById("saveButton").textContent = "Simpan Produk";
    modal.classList.add("show");
    document.getElementById("nama").focus();
}

function openEditModal(button) {
    form.reset();

    document.getElementById("productId").value = button.dataset.id;
    document.getElementById("nama").value = button.dataset.nama;
    document.getElementById("merek").value = button.dataset.merek;
    document.getElementById("harga").value = button.dataset.harga;
    document.getElementById("warna").value = button.dataset.warna;
    document.getElementById("ukuran").value = button.dataset.ukuran;
    document.getElementById("stok").value = button.dataset.stok;
    document.getElementById("berat").value = button.dataset.berat;

    document.getElementById("modalTitle").textContent = "Edit Produk";
    document.getElementById("modalSubtitle").textContent =
        "Perbarui informasi produk yang tersimpan.";
    document.getElementById("modalSymbol").textContent = "✎";
    document.getElementById("saveButton").textContent = "Simpan Perubahan";

    modal.classList.add("show");
    document.getElementById("nama").focus();
}

function closeModal() {
    modal.classList.remove("show");
}

function closeModalOutside(event) {
    if (event.target === modal) closeModal();
}

document.addEventListener("keydown", function(event) {
    if (event.key === "Escape") closeModal();
});

document.getElementById("searchInput").addEventListener("input", function() {
    const keyword = this.value.toLowerCase().trim();
    const rows = document.querySelectorAll(".product-row");
    let visible = 0;

    rows.forEach(function(row) {
        const match = row.dataset.search.includes(keyword);
        row.hidden = !match;
        if (match) visible++;
    });

    document.getElementById("emptySearch").hidden =
        visible > 0 || keyword === "";
});
</script>

</body>
</html>