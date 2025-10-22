<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServicoDiarioController;
use Illuminate\Support\Facades\Route;

// Redirecionar a página inicial para o login ou serviço diário
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('servico-diario.index');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return redirect()->route('servico-diario.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rotas do sistema de controle de serviço diário
Route::middleware(['auth'])->prefix('servico-diario')->name('servico-diario.')->group(function () {
    // Tela principal com checkboxes
    Route::get('/', [ServicoDiarioController::class, 'index'])->name('index');

    // AJAX para marcar/desmarcar tarefas
    Route::post('/toggle-tarefa', [ServicoDiarioController::class, 'toggleTarefa'])->name('toggle-tarefa');

    // AJAX para salvar observações
    Route::post('/salvar-observacoes', [ServicoDiarioController::class, 'salvarObservacoes'])->name('salvar-observacoes');

    // Relatórios e estatísticas
    Route::get('/relatorio', [ServicoDiarioController::class, 'relatorio'])->name('relatorio');

    // Configurações (admin)
    Route::get('/configuracoes', [ServicoDiarioController::class, 'configuracoes'])->name('configuracoes');
});require __DIR__.'/auth.php';
