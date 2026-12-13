<nav class="nav-menu">
    <div class="nav-title">Navigasi</div>
    <?php if (Auth::check()): ?>
        <?php $navUser = Auth::user(); ?>
        <a href="<?= BASE_URL ?>/dashboard/index">Dashboard</a>
        <a href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a>
        <a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
        <a href="<?= BASE_URL ?>/profil/index">Profil Saya</a>
        <?php if (($navUser["role"] ?? "") === "admin"): ?>
            <a href="<?= BASE_URL ?>/admin/kelola" class="nav-admin">Kelola Pengguna (Admin)</a>
        <?php endif; ?>
        <hr class="nav-divider">
        <a href="<?= BASE_URL ?>/auth/logout" class="nav-logout">Logout</a>
    <?php else: ?>
        <a href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a>
        <hr class="nav-divider">
        <a href="<?= BASE_URL ?>/auth/login">Login</a>
        <a href="<?= BASE_URL ?>/auth/register">Registrasi</a>
    <?php endif; ?>
</nav>
