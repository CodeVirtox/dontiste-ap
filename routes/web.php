<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\InvoicePrintController;
use App\Livewire\ContactPage;
use App\Livewire\Home;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::get('/contact', ContactPage::class)->name('contact');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blogPost:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/locale/{locale}', function (string $locale): RedirectResponse {
    abort_unless(in_array($locale, ['en', 'fr', 'ar'], true), 404);

    session(['locale' => $locale]);

    return redirect()->back();
})->name('locale.switch');

Route::middleware('auth')->group(function (): void {
    Route::get('/invoices/{invoice}/print', InvoicePrintController::class)->name('invoices.print');
});
