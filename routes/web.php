<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DrugController;

Route::get('/', function () {
    return redirect()->route('drugs.index');
});

Route::resource('drugs', DrugController::class);