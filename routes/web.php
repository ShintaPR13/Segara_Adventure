<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('customer.dashboard_customer');
});

Route::get('/masuk', function () {
    return view('customer.login_customer');
});

