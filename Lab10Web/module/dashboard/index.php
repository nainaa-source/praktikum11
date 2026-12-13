<?php
$user = Auth::user();
$db = new Database();
$totalArtikel = count($db->getAllArtikel());
?>

<div class="card">
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>.</p>

    <div class="info-grid">
        <div class="info-box">
            <span class="info-label">Email</span>
            <span class="info-value"><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></span>
        </div>
        <div class="info-box">
            <span class="info-label">Role</span>
            <span class="info-value">
                <span class="badge badge-<?= $user["role"] === "admin" ? "admin" : "user" ?>">
                    <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
                </span>
            </span>
        </div>
        <div class="info-box">
            <span class="info-label">Total Artikel</span>
            <span class="info-value"><?= $totalArtikel ?></span>
        </div>
    </div>

    <div class="action-bar">
        <a class="btn btn-primary" href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
        <a class="btn btn-secondary" href="<?= BASE_URL ?>/profil/index">Lihat Profil</a>
        <?php if ($user["role"] === "admin"): ?>
            <a class="btn btn-warning" href="<?= BASE_URL ?>/admin/kelola">Kelola Pengguna (Admin)</a>
        <?php endif; ?>
        <a class="btn btn-danger" href="<?= BASE_URL ?>/auth/logout">Logout</a>
    </div>
</div>
