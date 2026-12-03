<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuideController as AdminGuideController;
use App\Http\Controllers\Admin\ToolController as AdminToolController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::resourceVerbs([
    'create' => 'crear',
    'edit' => 'editar',
]);

Route::get('/', HomeController::class)->name('home');
Route::get('/guias', [GuideController::class, 'index'])->name('guides.index');
Route::get('/guias/{slug}', [GuideController::class, 'show'])->name('guides.show');
Route::get('/categorias', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categorias/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/herramientas', [PageController::class, 'tools'])->name('pages.tools');

Route::view('/linux', 'paginas.linux')->name('pages.linux');
Route::view('/windows', 'paginas.windows')->name('pages.windows');
Route::view('/mantenimiento-preventivo', 'paginas.mantenimiento')->name('pages.maintenance');
Route::view('/componentes', 'paginas.componentes')->name('pages.hardware');
Route::view('/seguridad', 'paginas.seguridad')->name('pages.safety');
Route::view('/diagnostico', 'paginas.diagnostico')->name('pages.diagnostics');
Route::view('/lista-revision', 'paginas.lista-revision')->name('pages.checklist');
Route::view('/glosario', 'paginas.glosario')->name('pages.glossary');
Route::view('/acerca-de', 'paginas.acerca-de')->name('pages.about');
Route::view('/contacto', 'paginas.contacto')->name('pages.contact');
Route::view('/reparaciones/no-enciende', 'paginas.diagnostico-no-enciende')->name('pages.diagnostico_no_enciende');
Route::view('/reparaciones/pantalla-azul', 'paginas.pantalla-azul')->name('pages.pantalla_azul');
Route::view('/reparaciones/sobrecalentamiento', 'paginas.sobrecalentamiento')->name('pages.sobrecalentamiento');
Route::view('/mantenimiento/limpieza-fisica', 'paginas.limpieza-fisica')->name('pages.limpieza_fisica');
Route::view('/respaldo/copias-seguridad', 'paginas.copia-seguridad')->name('pages.copia_seguridad');
Route::view('/respaldo/recuperar-archivos', 'paginas.recuperar-archivos')->name('pages.recuperar_archivos');
Route::view('/componentes/compatibilidad', 'paginas.compatibilidad-componentes')->name('pages.compatibilidad_componentes');
Route::view('/red/problemas-wifi', 'paginas.problemas-wifi')->name('pages.problemas_wifi');
Route::view('/perifericos/fallas-teclado-mouse', 'paginas.fallas-teclado-mouse')->name('pages.fallas_teclado_mouse');
Route::view('/reparaciones/primer-arranque', 'paginas.primer-arranque')->name('pages.primer_arranque');

Route::middleware('guest')->group(function () {
    Route::get('/acceso', [AuthController::class, 'create'])->name('login');
    Route::post('/acceso', [AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/registro', [RegisterController::class, 'create'])->name('register');
    Route::post('/registro', [RegisterController::class, 'store'])->middleware('throttle:6,1')->name('register.store');

    Route::prefix('administracion')->name('admin.')->group(function () {
        Route::get('/acceso', [AuthController::class, 'create'])->name('login');
        Route::post('/acceso', [AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    });
});

Route::middleware('auth')->post('/salir', [AuthController::class, 'destroy'])->name('logout');

Route::middleware(['auth', 'can:manage-content'])->prefix('administracion')->name('admin.')->group(function () {
    Route::post('/salir', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/gestion', fn () => view('admin.crud'))->name('crud');
    Route::get('/listas', [DashboardController::class, 'lists'])->name('listas');
    Route::resource('guias', AdminGuideController::class)
        ->except('show')
        ->names('guides')
        ->parameters(['guias' => 'guide']);
    Route::resource('categorias', AdminCategoryController::class)
        ->except('show')
        ->names('categories')
        ->parameters(['categorias' => 'category']);
    Route::resource('herramientas', AdminToolController::class)
        ->except('show')
        ->names('tools')
        ->parameters(['herramientas' => 'tool']);
});
