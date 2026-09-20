# Açıkhavada

PHP ile yerel çalıştırma: `php -S 127.0.0.1:8000`

Vercel, `static/index.html` dosyasını ve `assets/` içeriğini yayınlar.
PHP şablonlarında değişiklik yapıldığında veya medya eklendiğinde,
commit öncesinde `node scripts/export.mjs` çalıştırın.
PHP PATH üzerinde değilse `PHP_BINARY` ortam değişkenini php.exe yoluna ayarlayın.

Yerel dağıtım hazırlığı: `node scripts/build.mjs`.
Vercel ayarları `vercel.json` içindedir; çıktı klasörü `dist` olarak belirlenmiştir.
