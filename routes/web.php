<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    abort(404, 'Page not found');
});
