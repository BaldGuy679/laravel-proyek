<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - laravel-cd-demo
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return file_get_contents(public_path('index.html'));
});
