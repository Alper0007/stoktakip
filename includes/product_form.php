<?php
render_header($editing?'Ürün düzenle':'Ürün ekle');
$f=fn($k)=>e($values[$k] ?? '');
$err=fn($k)=>isset($errors[$k])?'<span class="field-error">'.e($errors[$k]).'</span>':'';
?>
<main class="container narrow">
<div class="page-head"><div><h2><?= $editing?'Ürünü düzenle':'Yeni ürün ekle' ?></h2><p>Ürün bilgilerini eksiksiz doldur.</p></div></div>
<?php if ($errors): ?><div class="alert error">⚠ Lütfen işaretli alanları düzeltin.</div><?php endif; ?>
<form method="post" action="<?= $editing?'product_edit.php?id='.urlencode($values['id']):'product_add.php' ?>" class="card form-grid" novalidate>
<div class="field full"><label>Ürün adı</label><input name="name" value="<?= $f('name') ?>" placeholder="Örn. Kablosuz Mouse"><?= $err('name') ?></div>
<div class="field full"><label>Kategori</label><input name="category" value="<?= $f('category') ?>" placeholder="Örn. Elektronik"><?= $err('category') ?></div>
<div class="field"><label>Fiyat (₺)</label><input type="number" step="0.01" name="price" value="<?= $f('price') ?>"><?= $err('price') ?></div>
<div class="field"><label>Stok</label><input type="number" name="stock" value="<?= $f('stock') ?>"><?= $err('stock') ?></div>
<div class="field"><label>Kritik stok</label><input type="number" name="critical_stock" value="<?= $f('critical_stock') ?>"><?= $err('critical_stock') ?></div>
<div class="field"><label>Durum</label><select name="status">
<option value="active" <?= ($values['status'] ?? '')==='active'?'selected':'' ?>>Aktif</option>
<option value="passive" <?= ($values['status'] ?? '')==='passive'?'selected':'' ?>>Pasif</option>
</select><?= $err('status') ?></div>
<div class="form-actions full">
<a class="button secondary" href="products.php">İptal</a>
<button class="button" type="submit"><?= $editing?'Güncelle':'Ekle' ?></button>
</div>
</form>
</main>
<?php render_footer(); ?>
