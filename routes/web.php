<?php

use App\Http\Controllers\CitizenController;
use App\Models\Ciudadano;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/estado-alerta', function () {
    $path = storage_path('app/alerta.json');
    if (file_exists($path)) {
        return response()->json(json_decode(file_get_contents($path), true));
    }
    return response()->json(['estado' => 'no_disponible']);
});

Route::get('/ciudadano-info', function () {
    return Ciudadano::first();
});

Route::get('/citizens', [CitizenController::class, 'index'])->name('citizens.index');
Route::get('/citizens/{citizen}/agendar', [CitizenController::class, 'agendar'])->name('citizens.agendar');
