<?php

use App\Filament\Resources\Purok1AMemberResource;
use App\Http\Controllers\PrintConroller;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/login');

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

// Route::view('profile', 'profile')
//     ->middleware(['auth'])
//     ->name('profile');

Route::get('/purok1/print-bulk', [PrintConroller::class, 'purok1PrintBulk'])->name('purok1.print_bulk');
require __DIR__ . '/auth.php';
