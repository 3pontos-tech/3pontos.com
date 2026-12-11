<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use TresPontosTech\Services\Http\Controllers\ServiceController;

Route::get('/servicos', [ServiceController::class, 'index'])->name('services.index');
Route::get('/servicos/{slug}', [ServiceController::class, 'show'])->name('services.show');
