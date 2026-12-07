<?php
declare(strict_types=1);
session_start();
define('DATA_DIR',__DIR__.'/../data');
define('PRODUCTS_FILE',DATA_DIR.'/products.json');
define('USERS_FILE',DATA_DIR.'/users.json');
function get_flash(): ?array {
    if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}
function set_flash(string $type,string $message): void { $_SESSION['flash']=['type'=>$type,'message'=>$message]; }
function e($v): string { return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); }
function asset(string $path): string {
    $file=__DIR__.'/../'.$path;
    return $path.'?v='.(file_exists($file)?filemtime($file):time());
}
