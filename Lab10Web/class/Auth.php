<?php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            $baseUrl = defined('BASE_URL') ? BASE_URL : '/Lab10Web';
            header("Location: " . $baseUrl . "/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("<h2>403 - Anda tidak memiliki hak akses.</h2><p>Halaman ini khusus untuk role <strong>" . htmlspecialchars($role, ENT_QUOTES, 'UTF-8') . "</strong>.</p><p><a href='" . (defined('BASE_URL') ? BASE_URL : '/Lab10Web') . "/dashboard/index'>Kembali ke Dashboard</a></p>");
        }
    }
}
