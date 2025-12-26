<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Api\DataParserController;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

Route::get('/tools/password-generator', function () {
    return Inertia::render('Tools/PasswordGenerator');
})->name('tools.password-generator');

Route::get('/tools/xml-json-parser', function () {
    return Inertia::render('Tools/XmlJsonParser');
})->name('tools.xml-json-parser');

Route::post('/api/fetch-data', [DataParserController::class, 'fetch'])->name('api.fetch-data');
