<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab10Web - Praktikum 11 Autentikasi &amp; Manajemen Sesi</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar-brand">
            <strong>Lab10Web</strong> <span>Praktikum 11 &middot; PHP OOP &amp; Auth</span>
        </div>
        <div class="topbar-user">
            <?php if (Auth::check()): ?>
                <?php $currentUser = Auth::user(); ?>
                <span>Halo, <strong><?= htmlspecialchars($currentUser["nama"], ENT_QUOTES, "UTF-8") ?></strong></span>
                <span class="badge badge-<?= $currentUser["role"] === "admin" ? "admin" : "user" ?>">
                    <?= htmlspecialchars($currentUser["role"], ENT_QUOTES, "UTF-8") ?>
                </span>
            <?php else: ?>
                <span>Mode Tamu</span>
            <?php endif; ?>
        </div>
    </header>

    <div class="layout">
        <aside class="sidebar">
            <?php include __DIR__ . "/sidebar.php"; ?>
        </aside>
        <main class="content">
