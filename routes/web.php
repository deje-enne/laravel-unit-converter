<?php

use App\Http\Controllers\UnitConverterController;
use App\Services\UnitConverterService;
use Illuminate\Support\Facades\Route;

Route::get('/', [UnitConverterController::class, 'index'])
    ->name('converter.index');

Route::get('/converter/{category}', [UnitConverterController::class, 'show'])
    ->whereIn('category', UnitConverterService::CATEGORIES)
    ->name('converter.show');

Route::post('/converter/{category}', [UnitConverterController::class, 'convert'])
    ->whereIn('category', UnitConverterService::CATEGORIES)
    ->name('converter.convert');