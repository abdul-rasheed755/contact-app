<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('contacts.index');
});
Route::get('contacts/export', [ContactController::class, 'export'])->name('contacts.export');

Route::resource('contacts', ContactController::class);