<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserOrderController;
use App\Http\Controllers\UserPanelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\ReportController;
use App\Models\Book;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $books = Book::with('category')->where('is_active', true)->latest()->take(8)->get();
    return view('welcome', compact('books'));
});

// Shop & Book Routes
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{book:slug}', [ShopController::class, 'show'])->name('shop.show');

// Pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->name('contact.send');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Routes (requires auth)
Route::middleware('auth')->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{book}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::post('/checkout/direct/{book}', [CheckoutController::class, 'directCheckout'])->name('checkout.direct');
    Route::post('/checkout/direct/{book}/store', [CheckoutController::class, 'storeDirect'])->name('checkout.direct.store');

    // User Orders
    Route::get('/my-orders', [UserOrderController::class, 'index'])->name('user.orders');
    Route::get('/my-orders/{order}', [UserOrderController::class, 'show'])->name('user.orders.show');
    Route::get('/my-orders/{order}/invoice', [UserOrderController::class, 'invoice'])->name('user.orders.invoice');

    // User Panel
    Route::get('/dashboard', [UserPanelController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/profile', [UserPanelController::class, 'profile'])->name('user.profile');
    Route::put('/profile', [UserPanelController::class, 'updateProfile'])->name('user.profile.update');
    Route::put('/profile/password', [UserPanelController::class, 'updatePassword'])->name('user.password.update');

    // Chat
    Route::get('/chat', [ChatController::class, 'index'])->name('user.chat');
    Route::post('/chat', [ChatController::class, 'store'])->name('user.chat.store');
    Route::get('/chat/fetch', [ChatController::class, 'fetch'])->name('user.chat.fetch');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('books', BookController::class)->except(['show']);

    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    // Chat
    Route::get('/chats', [AdminChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{user}', [AdminChatController::class, 'show'])->name('chats.show');
    Route::post('/chats/{user}', [AdminChatController::class, 'store'])->name('chats.store');
    Route::get('/chats/{user}/fetch', [AdminChatController::class, 'fetch'])->name('chats.fetch');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
