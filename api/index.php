<?php
// Router untuk Vercel
function dataFile(string $name): string {
    // Vercel hanya bisa menulis di /tmp
    $tmp = sys_get_temp_dir() . '/' . $name;
    $asli = __DIR__ . '/../data/' . $name;
    if (!file_exists($tmp)) file_put_contents($tmp, file_exists($asli) ? file_get_contents($asli) : '[]');
    return $tmp;
}
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if ($path === '') $path = 'index.php';
$boleh = ['index.php','detail.php','login.php','register.php','menu.php','logout.php','api/services.php'];
if (!in_array($path, $boleh, true)) { http_response_code(404); exit('Halaman tidak ditemukan'); }
require __DIR__ . '/../' . $path;
