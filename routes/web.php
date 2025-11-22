<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* Vistas normales */
Route::view('/', 'inicio')->name('inicio');
Route::view('/acerca', 'acerca')->name('acerca');
Route::view('/contacto', 'contacto')->name('contacto.form');

Route::post('/contacto', function (Request $r) {
    $validated = $r->validate([
        'nombre'  => 'required|string|max:120',
        'correo'  => 'required|email',
        'mensaje' => 'required|string|max:2000',
    ]);

    // Guardar en archivo
    $line = now() . ' | ' .
            $validated['nombre'] . ' | ' .
            $validated['correo'] . ' | ' .
            str_replace(["\r", "\n"], ' ', $validated['mensaje']) . PHP_EOL;
    Storage::append('contactos.txt', $line);

    // Guardar en sesión para mostrarlo inmediatamente
    session(['ultimo_contacto' => $validated]);

    return redirect()->route('contacto.form')->with('success', 'Mensaje enviado correctamente.');
})->name('contacto.store');