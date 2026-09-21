# Açıkhavada

PHP ile yerel çalıştırma: `php -S 127.0.0.1:8000`

Vercel, `static/index.html` dosyasını ve `assets/` içeriğini yayınlar.
PHP şablonlarında değişiklik yapıldığında veya medya eklendiğinde,
commit öncesinde `node scripts/export.mjs` çalıştırın.
PHP PATH üzerinde değilse `PHP_BINARY` ortam değişkenini php.exe yoluna ayarlayın.

Yerel dağıtım hazırlığı: `node scripts/build.mjs`.
Vercel ayarları `vercel.json` içindedir; çıktı klasörü `dist` olarak belirlenmiştir.

Marka şeridi: logo dosyaları `assets/images/brands/` altında; kaynaklar ve kontrol notları `assets/images/brands/sources.json` dosyasında tutulur.

Hakkımızda: PHP için `hakkimizda.php`, yerel statik önizleme için `hakkimizda.html`. Paylaşılan içerik `includes/about-content.html` dosyasındadır. `node scripts/build.mjs` iki statik sayfayı da hazırlar.

İletişim: `iletisim.php`, ortak başlık/altbilgi ile `includes/contact-content.html` içeriğini kullanır. Statik sürüm `iletisim.html` olarak üretilir. Form e-posta uygulamasında taslak açar; sunucudan doğrudan gönderim veya bülten aboneliği servisi bağlı değildir.

Blog: `blog.php` listeyi, `blog-yazi.php?yazi=...` yazı detayını açar. Yazılar `includes/blog-posts.json` içinde düzenlenir; `node scripts/build.mjs` PHP içerik parçalarını ve statik blog sayfalarını birlikte üretir. Kategori filtresi ve Türkçe karakter duyarlı arama tarayıcıda çalışır.
