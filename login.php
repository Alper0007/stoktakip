<?php
require __DIR__.'/includes/config.php';
require __DIR__.'/includes/auth.php';
require __DIR__.'/includes/layout.php';
if (is_logged_in()) { header('Location: products.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username=trim($_POST['username'] ?? '');
    $password=$_POST['password'] ?? '';
    if ($username==='' || $password==='') $error='Kullanıcı adı ve parola gereklidir.';
    elseif (login($username,$password)) { header('Location: products.php'); exit; }
    else $error='Kullanıcı adı veya parola hatalı.';
}
render_header('Giriş',false);
?>
<button type="button" class="theme-toggle floating" data-theme-toggle aria-label="Temayı değiştir"><span class="tt-icon">🌙</span><span class="tt-label">Koyu</span></button>
<main class="auth-body">
<section class="auth-card">
<div class="brand"><span class="brand-mark">▦</span>Stok<span>Takip</span></div>
<h1>Tekrar hoş geldin</h1>
<p class="lead">Ürün stoklarını tek ekrandan yönetmek için giriş yap.</p>
<?php if ($error): ?><div class="alert error">⚠ <?= e($error) ?></div><?php endif; ?>
<form method="post" action="login.php" class="auth-form">
<div class="field"><label for="username">Kullanıcı adı</label><input id="username" type="text" name="username" autocomplete="username" required></div>
<div class="field"><label for="password">Parola</label><input id="password" type="password" name="password" autocomplete="current-password" required></div>
<button class="button block" type="submit">Giriş yap</button>
</form>
<p class="hint">Deneme hesabı: <b>admin</b> / <b>password</b></p>
</section>
</main>
<?php render_footer(); ?>
