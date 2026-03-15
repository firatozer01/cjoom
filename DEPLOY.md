# Cjoom — Sunucu Kurulum Kılavuzu

Bu döküman, Cjoom uygulamasının **paylaşımlı hosting**, **VPS** veya **dedicated sunucu** üzerinde production'a alınması için adım adım kurulum talimatlarını içerir.

---

## İçindekiler

1. [Sunucu Gereksinimleri](#1-sunucu-gereksinimleri)
2. [Domain & DNS](#2-domain--dns)
3. [Dosyaları Sunucuya Yükle](#3-dosyaları-sunucuya-yükle)
4. [Veritabanı Oluştur](#4-veritabanı-oluştur)
5. [.env Yapılandırması](#5-env-yapılandırması)
6. [Bağımlılıkları Kur](#6-bağımlılıkları-kur)
7. [Storage & İzinler](#7-storage--izinler)
8. [Veritabanı Migration](#8-veritabanı-migration)
9. [Frontend Assets Build](#9-frontend-assets-build)
10. [Web Sunucusu Ayarları](#10-web-sunucusu-ayarları)
11. [Robots.txt Güncelle](#11-robotstxt-güncelle)
12. [Production Optimizasyonları](#12-production-optimizasyonları)
13. [Admin Kullanıcısı Oluştur](#13-admin-kullanıcısı-oluştur)
14. [Cron & Bakım](#14-cron--bakım)
15. [SSL (HTTPS)](#15-ssl-https)
16. [Sorun Giderme](#16-sorun-giderme)

---

## 1. Sunucu Gereksinimleri

### PHP
| Versiyon | Durum |
|----------|-------|
| PHP >= 8.2 | ✅ Gerekli |

Aktif olması gereken PHP uzantıları:

```
BCMath, Ctype, cURL, DOM, Fileinfo, JSON, Mbstring,
OpenSSL, PCRE, PDO, PDO_MySQL, Tokenizer, XML, GD
```

Kontrol etmek için:
```bash
php -m | grep -E "bcmath|ctype|curl|dom|fileinfo|json|mbstring|openssl|pdo|tokenizer|xml|gd"
```

### Diğer Yazılımlar
| Yazılım | Versiyon | Not |
|---------|----------|-----|
| MySQL | >= 8.0 | MariaDB >= 10.6 de çalışır |
| Composer | >= 2.x | PHP bağımlılık yöneticisi |
| Node.js | >= 18.x | Sadece build için (CI/CD önerilir) |
| Apache | >= 2.4 | mod_rewrite aktif olmalı |
| **VEYA** Nginx | >= 1.20 | FastCGI + PHP-FPM |

---

## 2. Domain & DNS

Domain'inizi sunucu IP'sine yönlendirin:

```
A    @        → <SUNUCU_IP>
A    www      → <SUNUCU_IP>
```

DNS değişikliklerinin yayılması 1-48 saat sürebilir.

---

## 3. Dosyaları Sunucuya Yükle

### Seçenek A — Git ile (Önerilen)

```bash
cd /var/www
git clone https://github.com/firatozer01/cjoom.git cjoom
cd cjoom
```

Sonraki güncellemeler için:
```bash
git pull origin main
```

### Seçenek B — FTP / SFTP

Proje klasörünü FTP ile `/var/www/cjoom/` altına yükleyin.
`vendor/` ve `node_modules/` klasörlerini yüklemeyin — bunlar kurulum adımında oluşturulacak.

### Seçenek C — SCP

```bash
scp -r /yerel/cjoom/ kullanici@SUNUCU_IP:/var/www/cjoom/
```

---

## 4. Veritabanı Oluştur

MySQL'e bağlanın:

```bash
mysql -u root -p
```

```sql
CREATE DATABASE cjoom CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'cjoom_user'@'localhost' IDENTIFIED BY 'GucluBirSifre123!';
GRANT ALL PRIVILEGES ON cjoom.* TO 'cjoom_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

> ⚠️ Şifreyi mutlaka değiştirin. `root` kullanıcısını production'da direkt kullanmayın.

---

## 5. .env Yapılandırması

Örnek dosyadan kopyalayın:

```bash
cd /var/www/cjoom
cp .env.example .env
```

`.env` dosyasını düzenleyin:

```env
APP_NAME="Cjoom"
APP_ENV=production
APP_KEY=                          # Boş bırakın, bir sonraki adımda üretilecek
APP_DEBUG=false
APP_URL=https://www.domain.com    # Gerçek domain adresiniz (https dahil)

APP_LOCALE=tr
APP_FALLBACK_LOCALE=tr

# Veritabanı
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cjoom
DB_USERNAME=cjoom_user
DB_PASSWORD=GucluBirSifre123!

# Cache & Session (database kullanılıyor)
CACHE_STORE=database
SESSION_DRIVER=database
SESSION_LIFETIME=120

# Mail (iletişim formu yoksa boş bırakılabilir)
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=mail@domain.com
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@domain.com
MAIL_FROM_NAME="Cjoom"

# Log
LOG_CHANNEL=stack
LOG_LEVEL=error
```

---

## 6. Bağımlılıkları Kur

### PHP Bağımlılıkları (Composer)

```bash
composer install --no-dev --optimize-autoloader
```

### Uygulama Anahtarı Üret

```bash
php artisan key:generate
```

---

## 7. Storage & İzinler

### Klasör İzinleri

```bash
chmod -R 755 /var/www/cjoom
chmod -R 775 /var/www/cjoom/storage
chmod -R 775 /var/www/cjoom/bootstrap/cache
chown -R www-data:www-data /var/www/cjoom
```

> Apache kullanıyorsanız `www-data`, Nginx + PHP-FPM kullanıyorsanız `nginx` veya `php-fpm` kullanıcısını kullanın.

### Storage Symlink Oluştur

Yüklenen dosyaların (logo, favicon, sponsor görselleri) web'den erişilebilir olması için:

```bash
php artisan storage:link
```

Bu komut `public/storage` → `storage/app/public` sembolik bağlantısını oluşturur.

---

## 8. Veritabanı Migration

```bash
php artisan migrate --force
```

### (Opsiyonel) Seed ile Başlangıç Verisi

Sektörleri eklemek için:
```bash
php artisan db:seed --class=SectorSeeder
```

Demo şirket verisi eklemek için (test ortamı):
```bash
php artisan db:seed --class=DemoCompanySeeder
```

---

## 9. Frontend Assets Build

Sunucuda Node.js varsa:

```bash
npm install
npm run build
```

> **Önerilen:** Frontend build'i lokal makinede yapıp `public/build/` klasörünü sunucuya yükleyin. Bu sayede sunucuda Node.js kurmanıza gerek kalmaz.

Lokal build → sunucuya yükleme:
```bash
# Lokal makinede
npm run build

# Sunucuya kopyala
scp -r public/build/ kullanici@SUNUCU_IP:/var/www/cjoom/public/
```

---

## 10. Web Sunucusu Ayarları

### Apache

Proje kök klasörünü içeren bir sanal host oluşturun:

```apache
<VirtualHost *:80>
    ServerName domain.com
    ServerAlias www.domain.com
    DocumentRoot /var/www/cjoom/public

    <Directory /var/www/cjoom/public>
        AllowOverride All
        Require all granted
        Options -Indexes
    </Directory>

    ErrorLog  ${APACHE_LOG_DIR}/cjoom_error.log
    CustomLog ${APACHE_LOG_DIR}/cjoom_access.log combined
</VirtualHost>
```

Dosya konumu: `/etc/apache2/sites-available/cjoom.conf`

Aktif edin:
```bash
a2ensite cjoom.conf
a2enmod rewrite
systemctl reload apache2
```

> **Önemli:** `AllowOverride All` olmadan `.htaccess` çalışmaz ve URL yönlendirmeleri bozulur.

---

### Nginx

```nginx
server {
    listen 80;
    server_name domain.com www.domain.com;
    root /var/www/cjoom/public;
    index index.php;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Dosya yükleme boyutu
    client_max_body_size 10M;
}
```

Dosya konumu: `/etc/nginx/sites-available/cjoom`

Aktif edin:
```bash
ln -s /etc/nginx/sites-available/cjoom /etc/nginx/sites-enabled/
nginx -t
systemctl reload nginx
```

---

## 11. Robots.txt Güncelle

`public/robots.txt` dosyasındaki sitemap URL'sini gerçek domain ile güncelleyin:

```txt
User-agent: *
Allow: /

Disallow: /admin
Disallow: /admin/
Disallow: /hesabim
Disallow: /hesabim/
Disallow: /giris
Disallow: /kayit
Disallow: /lang/
Disallow: /bildirimler/

Sitemap: https://www.domain.com/sitemap.xml
```

---

## 12. Production Optimizasyonları

Aşağıdaki komutları deployment sonrası mutlaka çalıştırın:

```bash
# Config cache
php artisan config:cache

# Route cache
php artisan route:cache

# View cache
php artisan view:cache

# Event cache
php artisan event:cache

# Autoloader optimize (composer install --optimize-autoloader ile zaten yapılıyor)
composer dump-autoload --optimize
```

### Tek Komut (CI/CD için)

```bash
php artisan optimize
```

Bu komut config, route, view cache işlemlerini tek seferde yapar.

---

## 13. Admin Kullanıcısı Oluştur

```bash
php artisan tinker
```

```php
$user = \App\Models\User::create([
    'name'     => 'Admin',
    'email'    => 'admin@domain.com',
    'password' => bcrypt('GucluAdminSifresi!'),
]);
$user->update(['is_admin' => true]);
```

Admin paneline erişim: `https://domain.com/admin`

---

## 14. Cron & Bakım

### Laravel Scheduler (Crontab)

```bash
crontab -e
```

Ekleyin:
```cron
* * * * * cd /var/www/cjoom && php artisan schedule:run >> /dev/null 2>&1
```

### Bakım Modu

Güncelleme yaparken siteyi bakım moduna alın:

```bash
# Bakım moduna al
php artisan down --message="Site güncelleniyor..." --retry=60

# Güncellemeyi yap...

# Bakım modundan çık
php artisan up
```

### Cache Temizle (Güncelleme Sonrası)

```bash
php artisan optimize:clear
php artisan optimize
```

---

## 15. SSL (HTTPS)

### Let's Encrypt ile Ücretsiz SSL (Certbot)

```bash
# Certbot kur
apt install certbot python3-certbot-apache    # Apache için
apt install certbot python3-certbot-nginx      # Nginx için

# Sertifika al ve otomatik yapılandır
certbot --apache -d domain.com -d www.domain.com   # Apache
certbot --nginx  -d domain.com -d www.domain.com   # Nginx
```

SSL aldıktan sonra `.env` dosyasında `APP_URL`'i `https://` ile güncelleyin:

```env
APP_URL=https://www.domain.com
```

Ve cache'i yenileyin:
```bash
php artisan config:cache
```

### HTTP → HTTPS Yönlendirmesi

**Apache** — `.htaccess` başına ekleyin:
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

**Nginx** — 80 portu için ayrı server bloğu:
```nginx
server {
    listen 80;
    server_name domain.com www.domain.com;
    return 301 https://www.domain.com$request_uri;
}
```

---

## 16. Sorun Giderme

### 500 Internal Server Error

```bash
# Log dosyasına bak
tail -100 /var/www/cjoom/storage/logs/laravel.log

# İzin sorunu olabilir
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data .
```

### Sayfa Bulunamadı (404)

- Apache: `AllowOverride All` ayarını kontrol edin
- Nginx: `try_files $uri $uri/ /index.php?$query_string;` satırını kontrol edin

### Görseller / Yüklenen Dosyalar Görünmüyor

```bash
php artisan storage:link
```

### CSS / JS Yüklenmiyor

```bash
# Build klasörünü kontrol et
ls public/build/

# Yeniden build al
npm run build
```

### Cache Sorunu

```bash
php artisan optimize:clear
```

### IP Geolocation Çalışmıyor

`SetLocale` middleware'i `ip-api.com` API'sini kullanıyor. Sunucunun dışarıya HTTP istekleri yapabildiğinden emin olun:

```bash
curl http://ip-api.com/json/8.8.8.8
```

---

## Deployment Checklist

Canlıya almadan önce aşağıdakileri işaretleyin:

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL=https://www.domain.com` (https dahil)
- [ ] Veritabanı bilgileri doğru
- [ ] `php artisan key:generate` çalıştırıldı
- [ ] `php artisan migrate --force` çalıştırıldı
- [ ] `php artisan storage:link` çalıştırıldı
- [ ] `npm run build` çalıştırıldı veya `public/build/` yüklendi
- [ ] `php artisan optimize` çalıştırıldı
- [ ] `public/robots.txt` sitemap URL'si güncellendi
- [ ] SSL sertifikası kuruldu
- [ ] Admin kullanıcısı oluşturuldu
- [ ] Storage/bootstrap/cache klasör izinleri `www-data` için ayarlandı

---

> **Destek:** Herhangi bir sorunla karşılaşırsanız `storage/logs/laravel.log` dosyasını inceleyin.
