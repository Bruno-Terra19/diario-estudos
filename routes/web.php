<?php

use App\Http\Controllers\EstudoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/estudos', [EstudoController::class, 'index'])->name('estudos.index');
Route::get('/estudos/create', [EstudoController::class, 'create'])->name('estudos.create');

Route::delete('/estudos/{estudo}', [EstudoController::class, 'destroy'])->name('estudos.destroy');

Route::post('/estudos', [EstudoController::class, 'store'])->name('estudos.store');

Route::get('/estudos/{estudo}/edit', [EstudoController::class, 'edit'])->name('estudos.edit');
Route::put('/estudos/{estudo}', [EstudoController::class, 'update'])->name('estudos.update');