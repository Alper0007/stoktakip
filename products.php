<?php
require __DIR__.'/includes/config.php';
require __DIR__.'/includes/auth.php';
require __DIR__.'/includes/layout.php';
require_once __DIR__.'/includes/product_repository.php';
require_login();

$products=get_products();
$allowedFilters=['all','active','passive','critical'];
$allowedSorts=['name_asc','name_desc','stock_asc','stock_desc','price_asc','price_desc'];
$filter=in_array($_GET['filter'] ?? '',$allowedFilters,true)?$_GET['filter']:'all';
$sort=in_array($_GET['sort'] ?? '',$allowedSorts,true)?$_GET['sort']:'name_asc';
$search=trim($_GET['search'] ?? '');

$total=count($products);
$totalStock=array_sum(array_column($products,'stock'));
$criticalCount=count(array_filter($products,fn($p)=>$p['stock']<=$p['critical_stock']));
$value=array_sum(array_map(fn($p)=>$p['stock']*$p['price'],$products));

$filtered=array_filter($products,function($p) use ($filter,$search){
    if ($filter==='active' && $p['status']!=='active') return false;
    if ($filter==='passive' && $p['status']!=='passive') return false;
    if ($filter==='critical' && $p['stock']>$p['critical_stock']) return false;
    if ($search!=='' && mb_stripos($p['name'],$search)===false) return false;
    return true;
});
usort($filtered,fn($a,$b)=>match($sort){
    'name_desc'=>strcasecmp($b['name'],$a['name']),
    'stock_asc'=>$a['stock']<=>$b['stock'],
    'stock_desc'=>$b['stock']<=>$a['stock'],
    'price_asc'=>$a['price']<=>$b['price'],
    'price_desc'=>$b['price']<=>$a['price'],
    default=>strcasecmp($a['name'],$b['name'])
});
$flash=get_flash();
render_header('Ürünler');
?>
<main class="container">
<div class="page-head">
<div><h2>Ürün Stok Yönetimi</h2><p>Ürünleri ekle, güncelle, sil ve stok durumunu takip et.</p></div>
<a class="button" href="product_add.php">+ Yeni ürün</a>
</div>

<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>" data-autohide><?= $flash['type']==='success'?'✓':'⚠' ?> <?= e($flash['message']) ?></div><?php endif; ?>

<section class="stats">
<article class="stat"><span class="stat-icon blue">📦</span><div class="stat-body"><span class="stat-label">Toplam ürün</span><strong class="stat-value"><?= $total ?></strong></div></article>
<article class="stat"><span class="stat-icon green">📊</span><div class="stat-body"><span class="stat-label">Toplam stok</span><strong class="stat-value"><?= (int)$totalStock ?> <small>adet</small></strong></div></article>
<article class="stat"><span class="stat-icon orange">⚠️</span><div class="stat-body"><span class="stat-label">Kritik stok</span><strong class="stat-value"><?= $criticalCount ?> <small>ürün</small></strong></div></article>
<article class="stat"><span class="stat-icon purple">💰</span><div class="stat-body"><span class="stat-label">Stok değeri</span><strong class="stat-value"><?= number_format($value,2,',','.') ?> <small>₺</small></strong></div></article>
</section>

<form method="get" class="filters" id="filterForm">
<input type="search" name="search" value="<?= e($search) ?>" placeholder="Ürün ara...">
<select name="filter" id="filter">
<option value="all">Tüm ürünler</option>
<option value="active">Aktif</option>
<option value="passive">Pasif</option>
<option value="critical">Kritik stok</option>
</select>
<select name="sort" id="sort">
<option value="name_asc">Ad A-Z</option>
<option value="name_desc">Ad Z-A</option>
<option value="stock_asc">Stok artan</option>
<option value="stock_desc">Stok azalan</option>
<option value="price_asc">Fiyat artan</option>
<option value="price_desc">Fiyat azalan</option>
</select>
<button class="button secondary" type="submit">Ara</button>
</form>

<?php if (!$filtered): ?>
<div class="empty"><div class="empty-icon">📭</div><?= $products ? 'Uygun kayıt bulunamadı.' : 'Henüz kayıt eklenmedi.' ?></div>
<?php else: ?>
<div class="table-card"><div class="table-wrap">
<table>
<thead><tr><th>Ürün</th><th>Kategori</th><th>Fiyat</th><th>Stok</th><th>Durum</th><th>İşlem</th></tr></thead>
<tbody>
<?php foreach($filtered as $p): $low=$p['stock']<=$p['critical_stock']; $pct=$p['critical_stock']>0?min(100,(int)round($p['stock']/($p['critical_stock']*3)*100)):100; ?>
<tr class="<?= $low?'critical':'' ?>">
<td><span class="product-name"><?= e($p['name']) ?></span><span class="product-sub">#<?= e(substr($p['id'],0,8)) ?></span></td>
<td><span class="tag"><?= e($p['category']) ?></span></td>
<td class="price"><?= number_format((float)$p['price'],2,',','.') ?> ₺</td>
<td>
<form method="post" action="stock_update.php" class="stock-cell">
<input type="hidden" name="id" value="<?= e($p['id']) ?>">
<div class="stepper">
<button type="submit" name="delta" value="-1" class="step" aria-label="Stoğu azalt" <?= (int)$p['stock']===0?'disabled':'' ?>>−</button>
<span class="step-value"><?= (int)$p['stock'] ?></span>
<button type="submit" name="delta" value="1" class="step" aria-label="Stoğu artır">+</button>
</div>
<div class="bar"><span class="<?= $low?'low':'' ?>" style="width:<?= max(4,$pct) ?>%"></span></div>
<small class="muted">Kritik seviye: <?= (int)$p['critical_stock'] ?></small>
</form>
</td>
<td><span class="badge <?= e($p['status']) ?>"><?= $p['status']==='active'?'Aktif':'Pasif' ?></span><?php if($low): ?><span class="badge danger">Kritik</span><?php endif; ?></td>
<td>
<div class="row-actions">
<a class="icon-btn" href="product_edit.php?id=<?= urlencode($p['id']) ?>">✎ Düzenle</a>
<form method="post" action="product_delete.php" onsubmit="return confirm('Bu ürünü silmek istediğine emin misin?')">
<input type="hidden" name="id" value="<?= e($p['id']) ?>">
<button class="icon-btn danger" type="submit">🗑 Sil</button>
</form>
</div>
</td></tr>
<?php endforeach; ?>
</tbody></table>
</div></div>
<?php endif; ?>
</main>
<script>
window.STOK_FILTER=<?= json_encode($filter) ?>;
window.STOK_SORT=<?= json_encode($sort) ?>;
window.STOK_HAS_QUERY=<?= json_encode(isset($_GET['filter'])||isset($_GET['sort'])||isset($_GET['search'])) ?>;
</script>
<?php render_footer(); ?>
