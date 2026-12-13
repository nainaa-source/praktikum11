<?php
// Jika sudah login, arahkan ke dashboard
if (Auth::check()) {
    header("Location: " . BASE_URL . "/dashboard/index");
    exit;
}

$pesan = "";
$tipePesan = "error";
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    $pesan = "Registrasi berhasil. Silakan login.";
                    $tipePesan = "success";
                    $nama = "";
                    $email = "";
                } else {
                    $pesan = "Registrasi gagal.";
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>

<div class="card auth-card">
    <h2>Registrasi Pengguna</h2>
    <p class="subtitle">Buat akun baru (role otomatis diatur sebagai <code>user</code>).</p>

    <?php if ($pesan !== ""): ?>
        <div class="alert alert-<?= $tipePesan ?>">
            <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <form method="post" class="app-form">
        <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password (minimal 8 karakter)</label>
            <input type="password" id="password" name="password" minlength="8" required>
        </div>

        <div class="form-group">
            <label for="konfirmasi">Konfirmasi Password</label>
            <input type="password" id="konfirmasi" name="konfirmasi" minlength="8" required>
        </div>

        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>

    <p class="auth-link">
        <a href="<?= BASE_URL ?>/auth/login">Sudah punya akun? Login</a>
    </p>
</div>
