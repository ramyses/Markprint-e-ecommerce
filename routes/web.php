<?php

use App\Http\Controllers\Pos\ReceiptController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Store\AccountController;
use App\Http\Controllers\Store\CatalogController;
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\OrderController;
use App\Livewire\Pos\Terminal;
use App\Livewire\Store\ArtRequestForm;
use App\Livewire\Store\CartPage;
use App\Livewire\Store\CheckoutPage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog');
Route::get('/produto/{product:slug}', [CatalogController::class, 'show'])->name('products.show');

Route::middleware('auth')->group(function () {
    Route::get('/carrinho', CartPage::class)->name('cart');
    Route::get('/checkout', CheckoutPage::class)->name('checkout');
    Route::get('/arte-sob-encomenda', ArtRequestForm::class)->name('art-requests.create');
    Route::get('/dashboard', fn () => redirect()->route('account'))->name('dashboard');
    Route::get('/minha-conta', [AccountController::class, 'index'])->name('account');
    Route::patch('/minha-conta/dados', [AccountController::class, 'updateProfile'])->name('account.profile');
    Route::put('/minha-conta/senha', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::patch('/minha-conta/endereco', [AccountController::class, 'updateAddress'])->name('account.address');
    Route::get('/meus-pedidos', fn () => redirect()->route('account', ['secao' => 'pedidos']))->name('orders.index');
    Route::get('/pedidos/{order}/itens/{item}/arte', [OrderController::class, 'downloadArtwork'])
        ->name('orders.artwork');
    Route::get('/profile', fn () => redirect()->route('account', ['secao' => 'dados']))->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');

Route::middleware('auth')->prefix('pdv')->name('pos.')->group(function () {
    Route::get('/', Terminal::class)->name('terminal');
    Route::get('/pedidos/{order}/comprovante', [ReceiptController::class, 'order'])->name('orders.receipt');
    Route::get('/orcamentos/{quote}/comprovante', [ReceiptController::class, 'quote'])->name('quotes.receipt');
});

require __DIR__.'/auth.php';
