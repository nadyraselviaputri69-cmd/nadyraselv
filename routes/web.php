<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/belajar', function () {
    echo "Hello World";
});

Route::fallback(function () {
    echo "maaf, alamat tidak ditemukan";
});

Route::get('/rpl1', function () {
    return view('rpl1');
});
