<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;


Route::controller(SiteController::class)->group(function() {
    Route::get('/', 'home')->name('site.home');
    route::get('/entrar', 'login')->name('site.login');
    route::get('/criar_conta',  'cadastrar')->name(  'site.cadastrar');
});
