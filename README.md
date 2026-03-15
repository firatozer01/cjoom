# Cjoom — Kurumsal Şirket & Video Rehberi

**Cjoom**, şirketlerin kurumsal tanıtım videolarını, CEO röportajlarını ve resmi duyurularını paylaşabildiği, kullanıcıların şirket profillerini takip edebildiği çift dilli (Türkçe / İngilizce) bir kurumsal içerik platformudur.

> Yorum yok, beğeni yok — sadece markaların kendi sesinden saf iş dünyası.

---

## Özellikler

### Genel
- 🌍 **Çift dil desteği** — Türkçe ve İngilizce (IP konum tespiti ile otomatik dil seçimi)
- 🔍 **Şirket rehberi** — Sektör, şehir, ülke ve anahtar kelimeye göre filtreleme
- 🎬 **Video platformu** — YouTube / Vimeo embed desteği (tanıtım, röportaj, lansman, kültür)
- 📣 **Duyurular** — Şirket basın bültenleri ve önemli gelişmeler
- 🔔 **Bildirim sistemi** — Takip edilen şirketlerin yeni içerikleri için bildirim
- 🗺️ **SEO uyumlu** — Sitemap.xml, hreflang, Open Graph, canonical URL
- 📱 **Responsive tasarım** — Tailwind CSS ile mobil uyumlu

### Şirket Hesabı
- Şirket profili oluşturma ve başvuru
- Logo, kapak fotoğrafı yükleme
- Türkçe + İngilizce açıklama ve marka bilgisi
- Video ve duyuru ekleme / yönetme
- Sosyal medya bağlantıları (LinkedIn, Twitter, Instagram, Facebook, YouTube)

### Admin Paneli
- Şirket başvuruları onaylama / reddetme
- İçerik moderasyonu
- Sektör yönetimi
- Site ayarları (logo, favicon, hero başlığı, Google Analytics)
- Sponsor yönetimi
- Kullanıcı yönetimi

---

## Teknoloji Yığını

| Katman | Teknoloji |
|--------|-----------|
| Backend | Laravel 12, PHP 8.2+ |
| Frontend | Tailwind CSS 4, Vite 7 |
| Veritabanı | MySQL 8.0+ |
| Font | Inter (Google Fonts) |
| Video | YouTube / Vimeo Embed |
| Dil Tespiti | ip-api.com (24 saat cache) |
| Cache / Session | MySQL (database driver) |

---

## Proje Yapısı

```
cjoom/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin paneli controller'ları
│   │   │   ├── Auth/           # Giriş & kayıt
│   │   │   ├── AnnouncementController.php
│   │   │   ├── CompanyController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── HomeController.php
│   │   │   ├── SitemapController.php
│   │   │   └── VideoController.php
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── SetLocale.php   # IP & session tabanlı dil tespiti
│   ├── Models/
│   │   ├── Company.php         # Slug ile route binding, lokalize accessor'lar
│   │   ├── Content.php         # Video & duyuru modeli, embed URL çözümleyici
│   │   ├── Sector.php
│   │   ├── Setting.php         # Key-value site ayarları
│   │   ├── Sponsor.php
│   │   └── User.php
│   └── Notifications/
│       └── NewAnnouncementNotification.php
├── database/
│   ├── migrations/             # 16 migration dosyası
│   └── seeders/                # Sektör & demo veri seeder'ları
├── resources/
│   ├── lang/
│   │   ├── en/app.php          # İngilizce çeviriler
│   │   └── tr/app.php          # Türkçe çeviriler
│   ├── css/app.css             # Tailwind CSS v4 + marka rengi (#f97316)
│   └── views/
│       ├── admin/              # Admin paneli görünümleri
│       ├── announcements/      # Duyuru liste & detay
│       ├── companies/          # Şirket liste & profil
│       ├── dashboard/          # Kullanıcı paneli
│       ├── home/               # Ana sayfa
│       ├── layouts/            # app.blade.php, admin.blade.php
│       ├── videos/             # Video liste & detay
│       └── sitemap.blade.php   # XML sitemap
├── routes/
│   └── web.php                 # TR + EN URL alias'ları
└── public/
    ├── build/                  # Vite build çıktısı (CSS/JS)
    ├── robots.txt
    └── .htaccess               # Laravel URL yönlendirme
```

---

## URL Yapısı

Tüm public sayfalar hem Türkçe hem İngilizce URL ile erişilebilir:

| Sayfa | TR URL | EN URL |
|-------|--------|--------|
| Ana Sayfa | `/` | `/` |
| Şirket Rehberi | `/sirketler` | `/companies` |
| Şirket Profili | `/sirketler/{slug}` | `/companies/{slug}` |
| Videolar | `/videolar` | `/videos` |
| Video Detay | `/videolar/{id}` | `/videos/{id}` |
| Duyurular | `/duyurular` | `/announcements` |
| Duyuru Detay | `/duyurular/{id}` | `/announcements/{id}` |
| Sitemap | `/sitemap.xml` | — |
| Giriş Yap | `/giris` | — |
| Kayıt Ol | `/kayit` | — |
| Hesabım | `/hesabim` | — |
| Admin | `/admin` | — |

---

## Dil Sistemi

Dil öncelik sırası (yüksekten düşüğe):

1. **Session** — Kullanıcı daha önce dil seçtiyse
2. **Cookie** — Kalıcı tercih
3. **IP Geolocation** — `ip-api.com` API (24 saat cache)
   - Türkiye IP → Türkçe
   - Diğer ülkeler → İngilizce
4. **Accept-Language header** — Tarayıcı dil ayarı
5. **Varsayılan** → Türkçe (local IP'ler için)

Dil değiştirme: `/lang/tr` veya `/lang/en`

---

## Yerel Geliştirme (Hızlı Başlangıç)

### Gereksinimler

- PHP >= 8.2
- Composer >= 2.x
- MySQL >= 8.0
- Node.js >= 18.x

### Kurulum

```bash
# 1. Repoyu klonla
git clone https://github.com/firatozer01/cjoom.git
cd cjoom

# 2. PHP bağımlılıklarını kur
composer install

# 3. Ortam dosyasını oluştur
cp .env.example .env
php artisan key:generate

# 4. .env dosyasını düzenle (DB bilgileri)
# DB_DATABASE=cjoom
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Veritabanı migration & seed
php artisan migrate
php artisan db:seed --class=SectorSeeder

# 6. Storage symlink
php artisan storage:link

# 7. Frontend
npm install
npm run dev

# 8. Geliştirme sunucusu
php artisan serve
```

Tarayıcıda açın: `http://localhost:8000`

### Admin Kullanıcısı Oluştur

```bash
php artisan tinker
```

```php
$user = \App\Models\User::create([
    'name'     => 'Admin',
    'email'    => 'admin@example.com',
    'password' => bcrypt('sifre123'),
]);
$user->update(['is_admin' => true]);
```

Admin paneli: `http://localhost:8000/admin`

---

## Ortam Değişkenleri

Kritik `.env` değerleri:

| Değişken | Açıklama | Örnek |
|----------|----------|-------|
| `APP_NAME` | Site adı | `Cjoom` |
| `APP_ENV` | Ortam | `local` / `production` |
| `APP_DEBUG` | Hata detayı | `false` (production'da) |
| `APP_URL` | Site URL'si | `https://www.domain.com` |
| `APP_LOCALE` | Varsayılan dil | `tr` |
| `DB_DATABASE` | Veritabanı adı | `cjoom` |
| `DB_USERNAME` | Veritabanı kullanıcısı | `cjoom_user` |
| `DB_PASSWORD` | Veritabanı şifresi | — |
| `CACHE_STORE` | Cache sürücüsü | `database` |
| `SESSION_DRIVER` | Session sürücüsü | `database` |

---

## Veritabanı Şeması

| Tablo | Açıklama |
|-------|----------|
| `users` | Kullanıcılar (`is_admin` flag'i ile) |
| `companies` | Şirket profilleri (slug, logo, açıklama TR/EN) |
| `contents` | Video & duyurular (başlık, açıklama TR/EN) |
| `sectors` | Sektörler (slug ile) |
| `company_follows` | Kullanıcı-şirket takip pivot tablosu |
| `notifications` | Laravel bildirim sistemi |
| `settings` | Key-value site ayarları |
| `sponsors` | Sponsor logolar ve linkleri |
| `sessions` | Oturum verileri (database driver) |
| `cache` | Önbellek (database driver) |

---

## Sitemap

Dinamik sitemap `/sitemap.xml` adresinde otomatik oluşturulur. Her URL için `hreflang` TR/EN alternates içerir. Google Search Console'a eklemek için: `https://domain.com/sitemap.xml`

---

## Production Deployment

Detaylı kurulum talimatları için: **[DEPLOY.md](DEPLOY.md)**

Özet:
```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
npm run build
php artisan optimize
```

---

## Lisans

Bu proje özel yazılımdır. Tüm haklar saklıdır.
