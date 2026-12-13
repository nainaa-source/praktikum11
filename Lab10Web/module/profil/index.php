<?php
$user = Auth::user();
?>

<div class="card">
    <h2>Profil Pengguna</h2>
    <p class="subtitle">Informasi akun berikut diambil langsung dari data session aktif di server.</p>

    <table class="data-table">
        <tbody>
            <tr>
                <th style="width: 220px;">ID Pengguna</th>
                <td><?= (int) $user["id"] ?></td>
            </tr>
            <tr>
                <th>Nama Lengkap</th>
                <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
            </tr>
            <tr>
                <th>Role / Hak Akses</th>
                <td>
                    <span class="badge badge-<?= $user["role"] === "admin" ? "admin" : "user" ?>">
                        <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
                    </span>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="action-bar">
        <a class="btn btn-secondary" href="<?= BASE_URL ?>/dashboard/index">Kembali ke Dashboard</a>
        <a class="btn btn-danger" href="<?= BASE_URL ?>/auth/logout">Logout</a>
    </div>
</div>
