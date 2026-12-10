<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JoinController;
use App\Http\Controllers\ModulController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PublicationController;
use Illuminate\Support\Facades\Route;

/*
| Halaman publik. Semua pengelolaan konten (anggota, news, agenda, modul,
| publikasi, sponsor) dilakukan lewat admin panel Filament di /admin.
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/about', 'pages.about.about')->name('about');

Route::get('/Sysadmin', [AnggotaController::class, 'sysadmin'])->name('divisi.sysadmin');
Route::get('/Cyber-Security', [AnggotaController::class, 'cybersecurity'])->name('divisi.cyber');
Route::get('/Network', [AnggotaController::class, 'networking'])->name('divisi.network');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{id}', [NewsController::class, 'show'])->whereNumber('id')->name('news.show');

Route::get('/organization', [OrganizationController::class, 'index'])->name('organization');

Route::get('/modules', [ModulController::class, 'index'])->name('modules.index');
Route::get('/modules/{id}', [ModulController::class, 'show'])->whereNumber('id')->name('modules.show');
Route::redirect('/modul', '/modules', 301);

Route::get('/publications', [PublicationController::class, 'index'])->name('publications.index');
Route::get('/publications/{id}', [PublicationController::class, 'show'])->whereNumber('id')->name('publications.show');

Route::get('/join', [JoinController::class, 'index'])->name('join');
Route::redirect('/oprec', '/join', 301);
