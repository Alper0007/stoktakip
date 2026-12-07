# StokTakip — Ürün Stok Yönetim Sistemi

PHP, HTML, CSS ve JavaScript ile geliştirilmiş ürün stok takip uygulaması. Veriler JSON dosyasında saklanır.

## Çalışan özellikler

- Giriş, PHP session ve çıkış (`password_hash` / `password_verify`)
- Ürün ekleme, listeleme, güncelleme, silme (CRUD)
- Hızlı stok artır/azalt
- JSON ile kalıcı veri
- PHP tarafında doğrulama; başarı, hata ve boş liste mesajları
- Arama, filtre ve sıralama
- Özet kartları, açık/koyu tema

## Kurulum

1. Klasörü XAMPP/MAMP `htdocs` içine `stoktakip` adıyla kopyalayın.
2. Apache'yi başlatın.
3. `http://localhost/stoktakip/login.php` adresini açın.

## Deneme hesabı

- Kullanıcı adı: `admin`
- Parola: `password`

## Veri dosyaları

- `data/products.json` — ürünler
- `data/users.json` — kullanıcı (parola hash olarak saklanır)
- `data/.htaccess` ve `includes/.htaccess` web erişimini kapatır (Apache).

## localStorage

- `stoktakip_filter`, `stoktakip_sort`: filtre/sıralama; yeniden açılışta uygulanır.
- `stoktakip_theme`: açık/koyu tema.

Parola veya oturum bilgisi localStorage'a yazılmaz.

## Notlar

GitHub Pages üzerinde PHP çalışmaz; localhost kullanın.
