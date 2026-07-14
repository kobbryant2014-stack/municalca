<?php

use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CitizenChatbotController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/institucion', [PublicController::class, 'institution'])->name('institution');
Route::get('/municipalidad', [PublicController::class, 'municipality'])->name('municipality');
Route::get('/gerencias', [PublicController::class, 'offices'])->name('offices.index');
Route::get('/gerencias/{office:slug}', [PublicController::class, 'office'])->name('offices.show');
Route::get('/turismo', [PublicController::class, 'tourism'])->name('tourism.index');
Route::get('/turismo/ancasmarka', fn () => redirect()->route('tourism.show', ['place' => 'ankasmarka'], 301));
Route::get('/turismo/{place:slug}', [PublicController::class, 'tourismPlace'])->name('tourism.show');
Route::get('/noticias', [PublicController::class, 'news'])->name('news.index');
Route::get('/noticias/{news:slug}', [PublicController::class, 'newsShow'])->name('news.show');
Route::get('/comunicados', [PublicController::class, 'announcements'])->name('announcements.index');
Route::get('/comunicados/{announcement:slug}', [PublicController::class, 'announcementShow'])->name('announcements.show');
Route::get('/documentos', [PublicController::class, 'documents'])->name('documents.index');
Route::get('/transparencia', [PublicController::class, 'transparency'])->name('transparency');
Route::get('/servicios', [PublicController::class, 'services'])->name('services');
Route::get('/contacto', [PublicController::class, 'contact'])->name('contact');
Route::post('/contacto', [PublicController::class, 'sendContact'])
    ->middleware('throttle:contact')
    ->name('contact.send');
Route::get('/politica-de-privacidad', [PublicController::class, 'privacy'])->name('privacy');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicController::class, 'robots'])->name('robots');
Route::post('/atencion-ciudadana/chatbot', CitizenChatbotController::class)
    ->middleware('throttle:chatbot')
    ->name('citizen.chatbot.message');

$staticPageSlugs = array_keys(config('calca_pages.pages'));
$staticPagePattern = implode('|', array_map(fn ($slug) => preg_quote($slug, '/'), $staticPageSlugs));

Route::get('/{staticPage}', [PublicController::class, 'staticPage'])
    ->where('staticPage', $staticPagePattern)
    ->name('static.page');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/{module}', [ContentController::class, 'index'])->name('content.index');
        Route::get('/{module}/crear', [ContentController::class, 'create'])->name('content.create');
        Route::post('/{module}', [ContentController::class, 'store'])->name('content.store');
        Route::get('/{module}/{id}/editar', [ContentController::class, 'edit'])->name('content.edit');
        Route::put('/{module}/{id}', [ContentController::class, 'update'])->name('content.update');
        Route::delete('/{module}/{id}', [ContentController::class, 'destroy'])->name('content.destroy');
    });
