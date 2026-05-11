<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AdminLoginController;
use App\Http\Controllers\Web\AdminDashboardController;
use App\Http\Controllers\Web\AdminEmpresaController;
use App\Http\Controllers\Web\AdminUsuarioController;
use App\Http\Controllers\Web\PainelController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (!auth()->check()) {
        return view('welcome');
    }
    
    if (auth()->user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }
    
    return redirect()->route('painel.dashboard');
});

// Política de Privacidade
Route::get('/politica-de-privacidade', function () {
    return view('politica-privacidade');
})->name('politica.privacidade');

// Rotas públicas de admin login
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
});

// Rotas protegidas de admin
Route::prefix('admin')->name('admin.')->middleware(['auth', \App\Http\Middleware\IsAdmin::class])->group(function () {
    // Logout
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Empresas
    Route::resource('empresas', AdminEmpresaController::class);
    Route::post('empresas/{empresa}/toggle', [AdminEmpresaController::class, 'toggleStatus'])->name('empresas.toggle');
    
    // Usuários
    Route::resource('usuarios', AdminUsuarioController::class);
});

// Rotas públicas do painel de usuário
Route::prefix('painel')->name('painel.')->group(function () {
    Route::get('/login', [PainelController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [PainelController::class, 'login'])->name('login.submit');
});

// Rotas protegidas do painel de usuário
Route::prefix('painel')->name('painel.')->middleware('auth')->group(function () {
    Route::post('/logout', [PainelController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [PainelController::class, 'dashboard'])->name('dashboard');
    
    // Respostas
    Route::get('/respostas', [PainelController::class, 'respostas'])->name('respostas');
    Route::get('/respostas/criar', [PainelController::class, 'criarResposta'])->name('respostas.criar');
    Route::post('/respostas', [PainelController::class, 'salvarResposta'])->name('respostas.salvar');
    Route::get('/respostas/{id}/editar', [PainelController::class, 'editarResposta'])->name('respostas.editar');
    Route::put('/respostas/{id}', [PainelController::class, 'atualizarResposta'])->name('respostas.atualizar');
    Route::delete('/respostas/{id}', [PainelController::class, 'excluirResposta'])->name('respostas.excluir');
    
    // Empresa
    Route::get('/empresa', [PainelController::class, 'empresa'])->name('empresa');
    Route::get('/empresa/editar', [PainelController::class, 'editarEmpresa'])->name('empresa.editar');
    Route::put('/empresa', [PainelController::class, 'atualizarEmpresa'])->name('empresa.atualizar');
    
    // Perfil
    Route::get('/perfil', [PainelController::class, 'perfil'])->name('perfil');
    Route::put('/perfil', [PainelController::class, 'atualizarPerfil'])->name('perfil.atualizar');
});
