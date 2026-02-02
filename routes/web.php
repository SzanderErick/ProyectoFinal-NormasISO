<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/dashboard', function () {
    if (Auth::user()->hasRole('Administrador')) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('usuario.catalogo');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('usuario')->name('usuario.')->group(function () {
    Route::get('/catalogo', function () {
        return view('usuario.catalogo');
    })->name('catalogo');

    Route::get('/mis-documentos', function () {
        return view('usuario.mis-documentos');
    })->name('mis-documentos');

    Route::get('/comprar/{id}', function ($id) {
        return view('usuario.comprar', ['documentoId' => $id]);
    })->name('comprar');

    Route::get('/ver-documento/{id}', function ($id) {
        return view('usuario.ver-documento', ['documentoId' => $id]);
    })->name('ver-documento');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        if (! Auth::user()->hasRole('Administrador')) {
            abort(403, 'No tienes permisos de administrador');
        }

        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/usuarios', function () {
        if (! Auth::user()->hasRole('Administrador')) {
            abort(403);
        }

        return view('admin.usuarios');
    })->name('usuarios');

    Route::get('/pagos', function () {
        if (! Auth::user()->hasRole('Administrador')) {
            abort(403);
        }

        return view('admin.pagos');
    })->name('pagos');

    Route::get('/accesos', function () {
        if (! Auth::user()->hasRole('Administrador')) {
            abort(403);
        }

        return view('admin.accesos');
    })->name('accesos');
});

require __DIR__.'/auth.php';
