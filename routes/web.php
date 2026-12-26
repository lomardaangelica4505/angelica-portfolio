
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactController;

Route::get('/', [ProjectController::class, 'portfolio'])->name('home');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware(['auth'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::resource('projects', ProjectController::class);
    Route::get('/contact-messages', [ContactController::class, 'index'])
    ->name('contact-messages.index');
    Route::delete('/contact-messages/{id}', [ContactController::class, 'destroy'])
    ->name('contact-messages.destroy');
});

require __DIR__.'/settings.php';
