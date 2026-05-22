<?php
// Halaman dinamis (target link internal)
// Menggunakan whitelist agar aman dari include file sembarangan.

$hal = $_GET['hal'] ?? 'home';

$routes = [
    'home' => 'home.php',
    'about' => 'about.php',
    'contact' => 'contact.php',
    'login' => 'login.php',

    // Jenis
    'jenis_list' => 'jenis_list.php',
    'jenis_form' => 'jenis_form.php',
    'jenis_detail' => 'jenis_detail.php',

    // Produk
    'produk_list' => 'produk_list.php',
    'produk_form' => 'produk_form.php',
    'produk_detail' => 'produk_detail.php',
    'produk_cari' => 'produk_cari.php',

    // My Studies
    'level_list' => 'level_list.php',
    'level_form' => 'level_form.php',
    'level_detail' => 'level_detail.php',

    'studies_list' => 'studies_list.php',
    'studies_form' => 'studies_form.php',
    'studies_detail' => 'studies_detail.php',
];

$file = $routes[$hal] ?? $routes['home'];
include_once $file;
