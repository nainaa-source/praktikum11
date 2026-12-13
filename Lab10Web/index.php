<?php
// Session wajib dimulai paling awal sebelum output apapun
session_start();
// Output buffering mencegah error 'Headers already sent' saat modul melakukan redirect
ob_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Mengambil path route dari PATH_INFO (atau fallback REQUEST_URI)
$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "" && isset($_SERVER["REQUEST_URI"])) {
    $uriPath = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    $base = rtrim(BASE_URL, "/");
    if ($base !== "" && strpos($uriPath, $base) === 0) {
        $uriPath = substr($uriPath, strlen($base));
    }
    $uriPath = preg_replace('#^/index\.php#', '', $uriPath);
    $path = $uriPath;
}

if (trim($path, "/") === "") {
    $path = "/artikel/index";
}

$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));

$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Whitelist routing (Praktikum 10 + Praktikum 11)
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php"
];

// Route yang membutuhkan login
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "admin/kelola"
];

// Route khusus role admin
$adminRoutes = [
    "admin/kelola"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

if (in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole("admin");
}

// Route aksi tanpa HTML (logout / hapus) dijalankan sebelum template
if (in_array($routeKey, ["auth/logout", "artikel/hapus"], true) && isset($routes[$routeKey])) {
    require $routes[$routeKey];
    ob_end_flush();
    exit;
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey]) && file_exists($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<div class='card'>";
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo "<p>Route <code>" . htmlspecialchars($routeKey, ENT_QUOTES, 'UTF-8') . "</code> tidak terdaftar pada sistem.</p>";
    echo "<a class='btn btn-secondary' href='" . BASE_URL . "/artikel/index'>Kembali ke Beranda</a>";
    echo "</div>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
