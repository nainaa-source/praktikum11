<?php
// Konfigurasi Base URL (sesuaikan dengan nama folder di htdocs/www)
if (!defined('BASE_URL')) {
    define('BASE_URL', '/Lab10Web');
}

// Konfigurasi koneksi database MySQL/MariaDB
$config = [
    'host'     => 'localhost',
    'username' => 'root',
    'password' => '',
    'db_name'  => 'lab10_web'
];
