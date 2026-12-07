<?php
require __DIR__.'/includes/config.php';
require __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/product_repository.php';
require_login();
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: products.php'); exit; }
if (delete_product($_POST['id'] ?? '')) set_flash('success','Ürün başarıyla silindi.');
else set_flash('error','Ürün bulunamadı.');
header('Location: products.php');
