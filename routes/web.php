<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/layanan', [PageController::class, 'services'])->name('services');
Route::get('/portofolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/testimoni', [PageController::class, 'testimonials'])->name('testimonials');
Route::get('/legalitas', [PageController::class, 'legalitas'])->name('legalitas');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [PageController::class, 'contactStore'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/proyek', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/proyek/{project}', [ProjectController::class, 'show'])->name('projects.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)->except(['show', 'create', 'edit']);
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except(['show', 'create', 'edit']);
    Route::resource('portfolios', \App\Http\Controllers\Admin\PortfolioController::class)->except(['show', 'create', 'edit']);
    Route::resource('projects', \App\Http\Controllers\Admin\ProjectController::class)->except(['show', 'create', 'edit']);
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class)->except(['show', 'create', 'edit']);
    Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class)->except(['show', 'create', 'edit']);
    Route::resource('documents', \App\Http\Controllers\Admin\LegalDocumentController::class)->except(['show', 'create', 'edit']);
    Route::resource('videos', \App\Http\Controllers\Admin\VideoController::class)->except(['show', 'create', 'edit']);
    Route::resource('organization', \App\Http\Controllers\Admin\OrganizationMemberController::class)->except(['show', 'create', 'edit']);
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['show', 'create', 'edit']);

    Route::get('messages', [\App\Http\Controllers\Admin\MessageController::class, 'index'])->name('messages.index');
    Route::patch('messages/{message}/toggle', [\App\Http\Controllers\Admin\MessageController::class, 'toggleRead'])->name('messages.toggle');
    Route::delete('messages/{message}', [\App\Http\Controllers\Admin\MessageController::class, 'destroy'])->name('messages.destroy');
});
