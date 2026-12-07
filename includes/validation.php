<?php
declare(strict_types=1);
function validate_product(array $v): array {
    $errors=[];
    $name=trim((string)($v['name'] ?? ''));
    if ($name==='') $errors['name']='Ürün adı boş bırakılamaz.';
    elseif (mb_strlen($name)<2) $errors['name']='Ürün adı en az 2 karakter olmalıdır.';
    if (trim((string)($v['category'] ?? ''))==='') $errors['category']='Kategori boş bırakılamaz.';
    if (!is_numeric($v['price'] ?? '') || (float)$v['price']<=0) $errors['price']='Fiyat 0’dan büyük sayısal bir değer olmalıdır.';
    if (!preg_match('/^\d+$/',(string)($v['stock'] ?? ''))) $errors['stock']='Stok 0 veya pozitif tam sayı olmalıdır.';
    if (!preg_match('/^\d+$/',(string)($v['critical_stock'] ?? ''))) $errors['critical_stock']='Kritik stok 0 veya pozitif tam sayı olmalıdır.';
    if (!in_array($v['status'] ?? '',['active','passive'],true)) $errors['status']='Geçerli bir durum seçin.';
    return $errors;
}
