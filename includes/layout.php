<?php
function render_header(string $title,bool $nav=true): void { ?>
<!doctype html>
<html lang="tr" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?> | StokTakip</title>
<script>
(function(){
  var t=null;
  try{t=localStorage.getItem('stoktakip_theme');}catch(e){}
  if(t!=='dark'&&t!=='light'){t=(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light';}
  document.documentElement.setAttribute('data-theme',t);
})();
</script>
<link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
</head>
<body>
<?php if ($nav): ?>
<header class="topbar">
<a class="brand" href="products.php"><span class="brand-mark">▦</span>Stok<span>Takip</span></a>
<nav>
<span class="user-chip">👤 <?= e($_SESSION['username'] ?? '') ?></span>
<button type="button" class="theme-toggle" data-theme-toggle aria-label="Temayı değiştir"><span class="tt-icon">🌙</span><span class="tt-label">Koyu</span></button>
<a class="nav-link danger" href="logout.php">Çıkış</a>
</nav>
</header>
<?php endif;
}
function render_footer(): void { ?>
<script src="<?= e(asset('assets/js/app.js')) ?>"></script>
</body>
</html>
<?php }
