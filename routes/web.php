<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CompanyApplicationController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SectorController as AdminSectorController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SponsorController as AdminSponsorController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// --- Sitemap & Robots ---
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', function () {
    return response(
        "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /hesabim\nDisallow: /giris\nDisallow: /kayit\nDisallow: /lang\n\nSitemap: " . route('sitemap'),
        200
    )->header('Content-Type', 'text/plain');
})->name('robots');

// --- Language Switch ---
Route::get('/lang/{locale}', function (string $locale) {
    $supported = ['tr', 'en'];
    if (in_array($locale, $supported)) {
        session(['locale' => $locale]);
        cookie()->queue(cookie()->forever('locale', $locale));
    }
    return redirect()->back()->withCookie(cookie()->forever('locale', $locale));
})->name('lang.switch');

// --- Public Routes ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// Companies — TR + EN URL aliases
Route::get('/sirketler', [CompanyController::class, 'index'])->name('companies.index');
Route::get('/sirketler/{company}', [CompanyController::class, 'show'])->name('companies.show');
Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index.en');
Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show.en');

// Videos — TR + EN URL aliases
Route::get('/videolar', [VideoController::class, 'index'])->name('videos.index');
Route::get('/videolar/{content}', [VideoController::class, 'show'])->name('videos.show');
Route::get('/videos', [VideoController::class, 'index'])->name('videos.index.en');
Route::get('/videos/{content}', [VideoController::class, 'show'])->name('videos.show.en');

// Announcements — TR + EN URL aliases
Route::get('/duyurular', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/duyurular/{content}', [AnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index.en');
Route::get('/announcements/{content}', [AnnouncementController::class, 'show'])->name('announcements.show.en');

// --- Auth ---
Route::get('/giris', [LoginController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/giris', [LoginController::class, 'login']);
Route::post('/cikis', [LoginController::class, 'logout'])->name('logout');

Route::get('/kayit', [RegisterController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/kayit', [RegisterController::class, 'register']);

// --- Company Application (auth required) ---
Route::get('/sirket-basvuru', [CompanyApplicationController::class, 'create'])->name('companies.apply')->middleware('auth');
Route::post('/sirket-basvuru', [CompanyApplicationController::class, 'store'])->name('companies.apply.store')->middleware('auth');

// --- Follow (auth required) ---
Route::post('/sirketler/{company}/takip', [FollowController::class, 'toggle'])->name('companies.follow')->middleware('auth');

// --- Notifications (auth required) ---
Route::middleware('auth')->prefix('bildirimler')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/{id}/oku', [NotificationController::class, 'markRead'])->name('read');
    Route::post('/hepsini-oku', [NotificationController::class, 'markAllRead'])->name('read-all');
});

// --- Member Dashboard (auth required) ---
Route::middleware('auth')->prefix('hesabim')->name('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('');
    Route::get('/sirket/duzenle', [DashboardController::class, 'editCompany'])->name('.company.edit');
    Route::put('/sirket/duzenle', [DashboardController::class, 'updateCompany'])->name('.company.update');
    Route::get('/icerik/ekle', [DashboardController::class, 'createContent'])->name('.content.create');
    Route::post('/icerik/ekle', [DashboardController::class, 'storeContent'])->name('.content.store');
    Route::delete('/icerik/{content}', [DashboardController::class, 'destroyContent'])->name('.content.destroy');
});

// --- Admin ---
Route::prefix('admin')->name('admin.')->middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('companies', AdminCompanyController::class)->except(['show']);
    Route::post('companies/{company}/onayla', [AdminCompanyController::class, 'approve'])->name('companies.approve');

    Route::resource('contents', AdminContentController::class)->only(['index', 'create', 'store', 'destroy']);

    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('users/{user}/toggle-admin', [AdminUserController::class, 'toggleAdmin'])->name('users.toggle-admin');

    Route::resource('sectors', AdminSectorController::class)->except(['show']);

    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::resource('sponsors', AdminSponsorController::class)->except(['show']);
});
