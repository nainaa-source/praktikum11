<?php
// Jika sudah login, arahkan ke dashboard
if (Auth::check()) {
    header("Location: " . BASE_URL . "/dashboard/index");
    exit;
}

$pesan = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db   = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            header("Location: " . BASE_URL . "/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>

<div class="card auth-card">
    <h2>Login</h2>
    <p class="subtitle">Masuk untuk mengakses dashboard dan mengelola artikel.</p>

    <?php if ($pesan !== ""): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <form method="post" class="app-form">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <p class="auth-link">
        <a href="<?= BASE_URL ?>/auth/register">Belum punya akun? Registrasi</a>
    </p>
</div>
