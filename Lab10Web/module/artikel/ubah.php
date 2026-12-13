<?php
$db = new Database();
$id = (int) ($_GET["id"] ?? 0);
$artikel = $db->getArtikelById($id);

if (!$artikel) {
    echo "<div class='card'><h2>Artikel tidak ditemukan</h2><p><a href='" . BASE_URL . "/artikel/index'>Kembali</a></p></div>";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul   = trim($_POST["judul"] ?? "");
    $isi     = trim($_POST["isi"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
    } else {
        $berhasil = $db->update("artikel", [
            "judul"   => $judul,
            "isi"     => $isi,
            "penulis" => $penulis
        ], "id", $id);

        if ($berhasil) {
            header("Location: " . BASE_URL . "/artikel/index");
            exit;
        } else {
            $pesan = "Gagal memperbarui artikel.";
        }
    }
}

$form = new Form(BASE_URL . "/artikel/ubah?id=" . $id, "Perbarui Artikel");
$form->addField("judul", "Judul Artikel", "text", $_POST["judul"] ?? $artikel["judul"]);
$form->addField("isi", "Isi Artikel", "textarea", $_POST["isi"] ?? $artikel["isi"]);
$form->addField("penulis", "Penulis", "text", $_POST["penulis"] ?? $artikel["penulis"]);
?>

<div class="card">
    <h2>Ubah Artikel</h2>
    <p class="subtitle">Memperbarui data artikel ID #<?= $id ?> (dilindungi login).</p>

    <?php if ($pesan !== ""): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <p style="margin-top: 16px;">
        <a href="<?= BASE_URL ?>/artikel/index">&larr; Kembali ke Daftar Artikel</a>
    </p>
</div>
