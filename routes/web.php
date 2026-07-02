<?php

use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| The welcome page is public. The redirect handler must be registered
| LAST since it uses a catch-all {code} parameter.
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Short link redirect handler — must be the LAST route.
Route::get('/{code}', RedirectController::class)
    ->where('code', '[A-Za-z0-9]{4,10}')
    ->name('redirect');
