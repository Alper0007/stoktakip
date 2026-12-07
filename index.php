<?php
require __DIR__.'/includes/auth.php';
header('Location: '.(is_logged_in()?'products.php':'login.php'));
