<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $messages = DB::table('messages')
        ->orderBy('created_at', 'desc')
        ->get();
    return view('dashboard', compact('messages'));
});
