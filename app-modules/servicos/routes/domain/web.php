<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use TresPontosTech\Servicos\Http\Controllers\ServicosController;

Route::get('/servicos', [ServicosController::class, 'index'])->name('servicos.index');
Route::get('/servicos/{slug}', [ServicosController::class, 'show'])->name('servicos.show');
