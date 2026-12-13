<?php
$pesan = "";
$user = Auth::user();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul   = trim($_POST["judul"] ?? "");
    $isi     = trim($_POST["isi"] ?? "");
    $penulis = trim($_POST["penulis"] ?? ($user["nama"] ?? "User"));

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
    } else {
        $db = new Database();
        $berhasil = $db->insert("artikel", [
            "judul"   => $judul,
            "isi"     => $isi,
            "penulis" => $penulis
        ]);
        if ($berhasil) {
            header("Location: " . BASE_URL . "/artikel/index");
            exit;
        } else {
            $pesan = "Gagal menyimpan artikel.";
        }
    }
}

$form = new Form(BASE_URL . "/artikel/tambah", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", $_POST["judul"] ?? "");
$form->addField("isi", "Isi Artikel", "textarea", $_POST["isi"] ?? "");
$form->addField("penulis", "Penulis", "text", $_POST["penulis"] ?? ($user["nama"] ?? ""));
?>

<div class="card">
    <h2>Tambah Artikel</h2>
    <p class="subtitle">Menggunakan class <code>Form</code> dan <code>Database</code> dari Praktikum 10 (dilindungi login).</p>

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
