<?php
// Pemeriksaan role ganda di sisi server (selain di router index.php)
Auth::requireRole("admin");

$db = new Database();
$currentUser = Auth::user();
$pesan = "";
$tipePesan = "success";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $targetId   = (int) ($_POST["user_id"] ?? 0);
    $targetRole = $_POST["role"] ?? "";

    if ($targetId === (int) $currentUser["id"]) {
        $pesan = "Anda tidak dapat mengubah role akun sendiri yang sedang aktif.";
        $tipePesan = "error";
    } elseif (!in_array($targetRole, ["user", "admin"], true)) {
        $pesan = "Role tidak valid.";
        $tipePesan = "error";
    } else {
        if ($db->updateUserRole($targetId, $targetRole)) {
            $pesan = "Role pengguna berhasil diperbarui.";
        } else {
            $pesan = "Gagal memperbarui role pengguna.";
            $tipePesan = "error";
        }
    }
}

$users = $db->getAllUsers();
?>

<div class="card">
    <h2>Kelola Pengguna (Khusus Admin)</h2>
    <p class="subtitle">Route <code>/admin/kelola</code> dilindungi oleh <code>Auth::requireRole('admin')</code>.</p>

    <?php if ($pesan !== ""): ?>
        <div class="alert alert-<?= $tipePesan ?>">
            <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Terdaftar</th>
                <th>Ubah Role</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int) $u["id"] ?></td>
                    <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
                    <td>
                        <span class="badge badge-<?= $u["role"] === "admin" ? "admin" : "user" ?>">
                            <?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($u["created_at"], ENT_QUOTES, "UTF-8") ?></td>
                    <td>
                        <?php if ((int) $u["id"] !== (int) $currentUser["id"]): ?>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="user_id" value="<?= (int) $u["id"] ?>">
                                <select name="role">
                                    <option value="user" <?= $u["role"] === "user" ? "selected" : "" ?>>user</option>
                                    <option value="admin" <?= $u["role"] === "admin" ? "selected" : "" ?>>admin</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                            </form>
                        <?php else: ?>
                            <em>(Akun aktif)</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
