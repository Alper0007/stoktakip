<?php
require __DIR__.'/includes/config.php';
require __DIR__.'/includes/auth.php';
require __DIR__.'/includes/layout.php';
require_once __DIR__.'/includes/product_repository.php';
require_once __DIR__.'/includes/validation.php';
require_login();
$errors=[]; $values=['name'=>'','category'=>'','price'=>'','stock'=>'','critical_stock'=>'','status'=>'active']; $editing=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $values=$_POST; $errors=validate_product($values);
    if (!$errors) { add_product($values); set_flash('success','Ürün başarıyla eklendi.'); header('Location: products.php'); exit; }
}
include __DIR__.'/includes/product_form.php';
