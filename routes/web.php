<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/payment/verify', function (Request $request) {
    $response = Http::post('http://localhost:8000/api/payment/verify', [
        'trackId' => $request->trackId,
        'success' => $request->success,
    ]);

    dd($response->json());
});
