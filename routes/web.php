<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
    Route::view('dashboard', 'dashboard')
        ->middleware(['auth', 'verified'])
        ->name('dashboard');

    // Menú adicional debajo de dashboard
    Route::view('ventas', 'ventas')
        ->middleware(['auth', 'verified'])
        ->name('ventas');

    Route::view('compras', 'compras')
        ->middleware(['auth', 'verified'])
        ->name('compras');

    Route::view('inventario', 'inventario')
        ->middleware(['auth', 'verified'])
        ->name('inventario');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    // Rutas para usuarios y roles
    Volt::route('admin/users', 'admin.users-index')->name('admin.users');
    Volt::route('admin/roles', 'admin.roles-index')->name('admin.roles');
});

require __DIR__.'/auth.php';

// ...existing code...

