<?php

use App\Http\Controllers\Admin\ArticuloController;
use App\Http\Controllers\Admin\EscalaController;
use App\Http\Controllers\Admin\EspecialistaController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\PublicoController;
use App\Http\Controllers\SesionController;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\CuentaActiva;
use App\Models\Articulo;
use App\Models\Escala;
use App\Models\Especialista;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EstadisticaController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\HorarioController;
use App\Http\Controllers\CitaController;

// ---------- Página pública (visitantes) ----------
Route::get('/', [PublicoController::class, 'inicio'])->name('home');

Route::get('/especialistas/{especialista:url_amigable}', [PublicoController::class, 'especialista'])
    ->name('especialistas.show');

Route::get('/blog/{articulo:url_amigable}', [PublicoController::class, 'articulo'])->name('articulos.show');

// ---------- Cuenta (sitio público) ----------
Route::middleware('guest')->group(function () {
    Route::get('/ingresar', [SesionController::class, 'mostrarLogin'])->name('login');
    Route::post('/ingresar', [SesionController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
    Route::get('/registro', [SesionController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [SesionController::class, 'registrar'])->middleware('throttle:5,1')->name('registro.post');
});
Route::post('/salir', [SesionController::class, 'salir'])->name('salir');

// ---------- Escalas: requieren cuenta (paciente, agendador o administrador) ----------
Route::middleware(['auth', CuentaActiva::class])->group(function () {
    Route::get('/evaluate/{escala}', [PublicoController::class, 'escala'])->name('escalas.show');
    Route::post('/evaluate/{escala}', [PublicoController::class, 'resultadoEscala'])->name('escalas.resultado');
    Route::get('/mis-resultados', [PublicoController::class, 'misResultados'])->name('resultados.index');
    Route::get('/mis-resultados/{resultado}', [PublicoController::class, 'verResultado'])->name('resultados.show');
    Route::post('/especialistas/{especialista:url_amigable}/citas', [CitaController::class, 'agendar'])->name('citas.store');
    Route::get('/mis-citas', [CitaController::class, 'index'])->name('citas.index');
    Route::patch('/mis-citas/{cita}/cancelar', [CitaController::class, 'cancelar'])->name('citas.cancelar');
});

// ---------- Panel administrativo (solo rol administrador) ----------
Route::prefix('gestion-stm')->name('admin.')->group(function () {

    Route::get('login', fn () => (Auth::check() && Auth::user()->esAdministrador())
        ? redirect()->route('admin.dashboard')
        : view('admin.auth.login'))->name('login');

    Route::post('login', function (Request $request) {
        $datos = $request->validate(['email' => 'required|email', 'password' => 'required']);

        $user = User::where('email', $datos['email'])->first();

        if (! $user || ! $user->activo || ! $user->esAdministrador()
            || ! Hash::check($datos['password'], $user->password)) {
            return back()->withErrors(['credenciales' => 'Credenciales incorrectas o sin permiso de administrador.'])
                ->onlyInput('email');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    })->middleware('throttle:5,1')->name('login.post');

    Route::post('logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    })->name('logout');

    Route::middleware(AdminAuth::class)->group(function () {

        Route::get('/', fn () => view('admin.dashboard', [
            'counts' => [
                'specialists' => Especialista::count(),
                'posts' => Articulo::count(),
                'scales' => Escala::count(),
                'users' => User::count(),
            ],
        ]))->name('dashboard');

        Route::resource('specialists', EspecialistaController::class)
            ->parameters(['specialists' => 'especialista'])->except('show');
        Route::resource('posts', ArticuloController::class)
            ->parameters(['posts' => 'articulo'])->except('show');
        Route::resource('scales', EscalaController::class)
            ->parameters(['scales' => 'escala'])->except('show');
        Route::resource('users', UsuarioController::class)
            ->parameters(['users' => 'usuario'])->only(['index', 'edit', 'update']);
        Route::get('stats', [EstadisticaController::class, 'index'])->name('stats.index');
        Route::get('specialists/{especialista}/horarios', [HorarioController::class, 'edit'])->name('horarios.edit');
        Route::put('specialists/{especialista}/horarios', [HorarioController::class, 'update'])->name('horarios.update');
        Route::get('citas', [AgendaController::class, 'index'])->name('agenda.index');
        Route::patch('citas/{cita}/cancelar', [AgendaController::class, 'cancelar'])->name('agenda.cancelar');
    });
});