<?php
require __DIR__.'/includes/config.php';
require __DIR__.'/includes/auth.php';
require __DIR__.'/includes/layout.php';
require_once __DIR__.'/includes/product_repository.php';
require_once __DIR__.'/includes/validation.php';
require_login();
$id=$_GET['id'] ?? '';
$product=find_product($id);
if (!$product) { set_flash('error','Ürün bulunamadı.'); header('Location: products.php'); exit; }
$errors=[]; $values=$product; $editing=true;
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $values=array_merge($product,$_POST); $values['id']=$id; $errors=validate_product($values);
    if (!$errors) { update_product($id,$values); set_flash('success','Ürün başarıyla güncellendi.'); header('Location: products.php'); exit; }
}
include __DIR__.'/includes/product_form.php';
