<?php
require __DIR__.'/includes/config.php';
require __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/product_repository.php';
require_login();
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: products.php'); exit; }
$id=$_POST['id'] ?? '';
$delta=(int)($_POST['delta'] ?? 0);
$p=find_product($id);
if (!$p) set_flash('error','Ürün bulunamadı.');
elseif (!in_array($delta,[-1,1],true)) set_flash('error','Geçersiz stok işlemi.');
elseif ($p['stock']+$delta<0) set_flash('error','Stok 0’ın altına düşemez.');
else {
    $p['stock'] += $delta;

    // Stok 0'dan yukarı çıktıysa pasif ürünü tekrar aktif yap
    if ($p['stock'] > 0 && $p['status'] === 'passive') {
        $p['status'] = 'active';
    }

    // İstersen tersini de yap: stok 0'a düşerse pasif olsun
    if ($p['stock'] === 0) {
        $p['status'] = 'passive';
    }

    update_product($id, $p);
    set_flash('success', $p['name'].' stoğu güncellendi: '.$p['stock'].' adet.');
}
header('Location: products.php');
