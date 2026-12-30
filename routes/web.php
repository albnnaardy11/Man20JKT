<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PageController as PublicPageController;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', HomeController::class)->name('public.home');
Route::get('/virtual-tour', PublicPageController::class)
    ->defaults('component', 'Public/VirtualTour/Index')
    ->name('public.virtual-tour');
Route::get('/login', fn () => Inertia::render('Auth/Login'))->name('login');

$publicPages = [
    'profil' => ['about', 'Public/About/Index'],
    'akademik' => ['academic', 'Public/Academic/Index'],
    'program-unggulan' => ['programs', 'Public/Programs/Index'],
    'informasi/berita' => ['information.news', 'Public/Information/News/Index'],
    'informasi/pengumuman' => ['information.announcements', 'Public/Information/Announcements/Index'],
    'informasi/agenda' => ['information.events', 'Public/Information/Events/Index'],
    'informasi/prestasi' => ['information.achievements', 'Public/Information/Achievements/Index'],
    'informasi/galeri' => ['information.gallery', 'Public/Information/Gallery/Index'],
    'layanan' => ['services', 'Public/Services/Index'],
    'ppdb' => ['ppdb', 'Public/PPDB/Index'],
    'kontak' => ['contact', 'Public/Contact/Index'],
];

foreach ($publicPages as $path => [$name, $component]) {
    Route::get('/'.$path, PublicPageController::class)
        ->defaults('component', $component)
        ->name('public.'.$name);
}

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    $adminPages = [
        'profil' => ['profile', 'Admin/Profile/Index'],
        'berita' => ['news', 'Admin/News/Index'],
        'pengumuman' => ['announcements', 'Admin/Announcements/Index'],
        'agenda' => ['events', 'Admin/Events/Index'],
        'prestasi' => ['achievements', 'Admin/Achievements/Index'],
        'galeri' => ['gallery', 'Admin/Gallery/Index'],
        'guru' => ['teachers', 'Admin/Teachers/Index'],
        'fasilitas' => ['facilities', 'Admin/Facilities/Index'],
        'akademik' => ['academic', 'Admin/Academic/Index'],
        'ppdb' => ['ppdb', 'Admin/PPDB/Index'],
        'media' => ['media', 'Admin/Media/Index'],
        'menu' => ['menus', 'Admin/Menus/Index'],
        'pengguna' => ['users', 'Admin/Users/Index'],
        'pengaturan' => ['settings', 'Admin/Settings/Index'],
    ];

    foreach ($adminPages as $path => [$name, $component]) {
        Route::get('/'.$path, AdminPageController::class)
            ->defaults('component', $component)
            ->name($name);
    }
});
