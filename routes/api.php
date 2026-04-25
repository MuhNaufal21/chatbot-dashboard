<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::post('/receive-message', function (Request $request) {
    DB::table('messages')->insert([
        'phone' => $request->phone,
        'message' => $request->message,
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return response()->json([
        'status' => 'success'
    ]);
});