<?php

use Illuminate\Support\Facades\Route;

Route::get('/sobre', function () {
    return view('sobre');
});
