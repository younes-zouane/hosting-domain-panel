<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Client\DashboardController as ClientDashboard;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ClientServiceController;
use App\Http\Controllers\Client\ClientServiceController as ClientClientServiceController;
use App\Http\Controllers\Client\InvoiceController;
use App\Http\Controllers\Client\SupportController as ClientSupportController;
use App\Http\Controllers\Admin\SupportTicketController;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\RegisteredUserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest');

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif (auth()->user()->isClient()) {
        return redirect()->route('client.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
        Route::resource('clients', ClientController::class);
        Route::resource('services', ServiceController::class);
        Route::resource('client-services', ClientServiceController::class);
        Route::get('/client-services/{id}', [ClientServiceController::class, 'show'])->name('admin.client-services.show');
        // Admin Support Tickets
        Route::get('support', [SupportTicketController::class, 'index'])
            ->name('support.index');

        Route::get('support/{ticket}', [SupportTicketController::class, 'show'])
            ->name('support.show');

        Route::post('support/{ticket}/reply', [SupportTicketController::class, 'reply'])
            ->name('support.reply');

        Route::post('support/{ticket}/close', [SupportTicketController::class, 'close'])
            ->name('support.close');

        Route::delete('/support/{ticket}', [SupportTicketController::class, 'destroy'])
            ->name('support.destroy');

        Route::get('/invoices/{invoice}', [\App\Http\Controllers\Client\InvoiceController::class, 'show'])
            ->name('invoices.show');

    });

    Route::middleware('role:client')->prefix('client')->name('client.')->group(function () {
        Route::get('/dashboard', ClientDashboard::class)->name('dashboard');
        Route::get('services', [ClientClientServiceController::class, 'index'])->name('services.index');
        Route::get('services/create', [ClientClientServiceController::class, 'create'])->name('services.create');
        Route::post('services', [ClientClientServiceController::class, 'store'])->name('services.store');
        Route::get('services/{id}', [ClientClientServiceController::class, 'show'])->name('services.show');
        Route::get('services/{id}/renew', [ClientClientServiceController::class, 'renew'])->name('services.renew');
        Route::put('services/{id}/renew', [ClientClientServiceController::class, 'renewUpdate'])->name('services.renew.update');
        
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

        // Invoice routes
        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::post('/invoices/{invoice}/pay', [InvoiceController::class, 'pay'])
        ->name('invoices.pay');

        //Support routes
        Route::get('/support', [\App\Http\Controllers\Client\SupportController::class, 'index'])->name('support.index');
        Route::get('/support/{ticket}', [\App\Http\Controllers\Client\SupportController::class, 'show'])->name('support.show');
        Route::post('/support', [\App\Http\Controllers\Client\SupportController::class, 'store'])->name('support.store');
        Route::post('/support/{ticket}/reply', [\App\Http\Controllers\Client\SupportController::class, 'reply'])->name('support.reply');

    });

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
