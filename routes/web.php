<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RfqController;
use App\Http\Controllers\Admin;

Route::redirect('/', '/fa');
Route::get('/download/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) abort(404);
    return response()->file($filePath);
})->where('path', '.*');

Route::prefix('{locale}')
    ->whereIn('locale', ['fa','en'])
    ->middleware(['setlocale','web'])
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/about', [PageController::class, 'about'])->name('about');
        Route::get('/values', [PageController::class, 'values'])->name('values');
        Route::get('/services', [PageController::class, 'services'])->name('services');
        Route::get('/products', [ProductController::class, 'index'])->name('products');
        Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
        Route::get('/catalogs', [CatalogController::class, 'index'])->name('catalogs');
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
        Route::get('/contact', [ContactController::class, 'show'])->name('contact');
        Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
        Route::get('/rfq', [RfqController::class, 'create'])->name('rfq.create');
        Route::post('/rfq', [RfqController::class, 'store'])->name('rfq.store');

        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
        Route::get('/verify/{token}', [AuthController::class, 'verify'])->name('verify');
        Route::get('/forgot', [AuthController::class, 'showForgot'])->name('forgot');
        Route::post('/forgot', [AuthController::class, 'sendReset'])->middleware('throttle:5,1');
        Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
    });

Route::prefix('{locale}/admin')
    ->whereIn('locale', ['fa','en'])
    ->middleware(['setlocale','web','auth','role:admin,sales'])
    ->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/users', [Admin\UserController::class, 'index'])->middleware('role:admin')->name('admin.users');
        Route::patch('/users/{user}/role', [Admin\UserController::class, 'updateRole'])->middleware('role:admin')->name('admin.users.role');
        Route::patch('/users/{user}/status', [Admin\UserController::class, 'updateStatus'])->middleware('role:admin')->name('admin.users.status');

        Route::resource('products', Admin\ProductController::class)->except('show')->names('admin.products');
        Route::resource('catalogs', Admin\CatalogController::class)->except('show')->names('admin.catalogs');
        Route::resource('projects', Admin\ProjectController::class)->except('show')->names('admin.projects');

        Route::get('/rfqs', [Admin\RfqController::class, 'index'])->name('admin.rfqs');
        Route::patch('/rfqs/{rfq}/status', [Admin\RfqController::class, 'updateStatus'])->name('admin.rfqs.status');
        Route::get('/messages', [Admin\MessageController::class, 'index'])->name('admin.messages');
        Route::patch('/messages/{message}/read', [Admin\MessageController::class, 'markRead'])->name('admin.messages.read');
    });