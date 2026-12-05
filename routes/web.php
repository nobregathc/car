<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\CategoriaServicoController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServicoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/contacto', [PaginaController::class, 'contacto'])->name('contacto');
Route::post('/contacto', [PaginaController::class, 'enviarContacto'])->name('contacto.enviar');

Route::get('/servicos', [ServicoController::class, 'index'])->name('servicos.index');
Route::get('/categorias', [CategoriaServicoController::class, 'index'])->name('categorias.index');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/calendario', [AgendamentoController::class, 'calendario'])->name('admin.calendario');
    Route::patch('/admin/agendamentos/{agendamento}/estado', [AgendamentoController::class, 'atualizarEstado'])->name('admin.agendamentos.estado');

    Route::get('/servicos/criar', [ServicoController::class, 'create'])->name('servicos.create');
    Route::post('/servicos', [ServicoController::class, 'store'])->name('servicos.store');
    Route::get('/servicos/{servico}/editar', [ServicoController::class, 'edit'])->name('servicos.edit');
    Route::put('/servicos/{servico}', [ServicoController::class, 'update'])->name('servicos.update');
    Route::delete('/servicos/{servico}', [ServicoController::class, 'destroy'])->name('servicos.destroy');

    Route::get('/categorias/criar', [CategoriaServicoController::class, 'create'])->name('categorias.create');
    Route::post('/categorias', [CategoriaServicoController::class, 'store'])->name('categorias.store');
    Route::get('/categorias/{categoria}/editar', [CategoriaServicoController::class, 'edit'])->name('categorias.edit');
    Route::put('/categorias/{categoria}', [CategoriaServicoController::class, 'update'])->name('categorias.update');
    Route::delete('/categorias/{categoria}', [CategoriaServicoController::class, 'destroy'])->name('categorias.destroy');
});

Route::get('/servicos/{servico}', [ServicoController::class, 'show'])->name('servicos.show');
Route::get('/categorias/{categoria}', [CategoriaServicoController::class, 'show'])->name('categorias.show');

Route::middleware('auth')->group(function () {
    Route::get('/agendar', [AgendamentoController::class, 'create'])->name('agendamentos.create');
    Route::post('/agendar', [AgendamentoController::class, 'store'])->name('agendamentos.store');
    Route::get('/meus-agendamentos', [AgendamentoController::class, 'meusAgendamentos'])->name('agendamentos.meus');
    Route::post('/agendamentos/{agendamento}/cancelar', [AgendamentoController::class, 'cancelar'])->name('agendamentos.cancelar');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
