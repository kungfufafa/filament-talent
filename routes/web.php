<?php

use App\Livewire\Auth\PhoneLogin;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::get('/phone-login', PhoneLogin::class)
    ->middleware([
        'web',
        DisableBladeIconComponents::class,
        DispatchServingFilamentEvent::class,
    ])
    ->name('login.phone');
