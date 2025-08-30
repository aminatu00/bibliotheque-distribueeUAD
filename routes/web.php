<?php

use Illuminate\Support\Facades\Route;
use App\Models\Etudiant;
use App\Models\EtudiantUGB;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\EtudiantUGBController;
use App\Http\Controllers\OuvrageController;
use App\Http\Controllers\AuteurController;

use App\Http\Controllers\OuvrageUGBController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\PretController;
use App\Http\Controllers\PretUGBController;
use App\Http\Controllers\EmployeUGBController;
use App\Http\Controllers\AuteurUGBController;
use App\Http\Controllers\SyncController;
use App\Http\Controllers\Auth\AdminLoginController;



use App\Http\Controllers\AdminUadDashboardController;
use App\Http\Controllers\AdminUgbDashboardController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});



Route::resource('etudiants', EtudiantController::class);

Route::resource('etudiantsuad', EtudiantController::class);

Route::resource('ouvrages', OuvrageController::class);

Route::resource('auteurs', AuteurController::class);


Route::resource('employes', EmployeController::class);


Route::resource('prets', PretController::class);








Route::get('/sync-auteurs', [SyncController::class, 'auteurs'])->name('sync.auteurs');


// 🔐 Formulaires de connexion séparés
Route::get('/login-uad', function () {
    return view('auth.login-uad');
})->name('login.uad.form');

Route::get('/login-ugb', function () {
    return view('auth.login-ugb');
})->name('login.ugb.form');

// 🔐 Traitement connexion UAD
Route::post('/login-uad', [EtudiantController::class, 'login'])->name('login.uad');

// 🔐 Traitement connexion UGB





Route::get('/espace-etudiant', function () {
    if (!session()->has('etudiant')) {
        return redirect()->route('login.uad.form')->withErrors(['Accès refusé. Veuillez vous connecter.']);
    }

    $etudiant = Etudiant::find(session('etudiant'));

    return view('etudiantsuad.dashboard', compact('etudiant'));
})->name('etudiants.dashboard');

Route::get('/logout', function () {
    session()->forget('etudiant');
    session()->forget('etudiant_ugb');
    return redirect('/'); // ou route('login.uad.form')
})->name('logout');


Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login']);


Route::middleware(['auth:admin'])->group(function () {
    Route::get('/adminuad/dashboard', [AdminUadDashboardController::class, 'index'])->name('adminuad.dashboard');
    Route::get('/adminugb/dashboard', [AdminUgbDashboardController::class, 'index'])->name('adminugb.dashboard');
});

Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');

Route::get('/admin/all-etudiants', [App\Http\Controllers\AdminController::class, 'allEtudiants'])->name('admin.all-etudiants');


Route::post('/logout-uad', function () {
    session()->forget('etudiant_uad');
    return redirect('/');
})->name('logout.uad');













// Dashboard étudiant UAD
Route::get('/dashboard-uad', [EtudiantController::class, 'dashboard'])->name('dashboard.uad');

// Page bibliothèque (ouvrages disponibles)
Route::get('/bibliotheque-uad', [EtudiantController::class, 'bibliotheque'])->name('bibliotheque.uad');

// Emprunter un ouvrage
Route::post('/emprunter-uad/{id}', [EtudiantController::class, 'emprunter'])->name('emprunter.uad');

// Déconnexion
Route::get('/logout-uad', function () {
    session()->forget('etudiant_uad');
    return redirect('/');
})->name('logout.uad');

// Même chose pour UGB

Route::get('/logout-ugb', function () {
    session()->forget('etudiant_ugb');
    return redirect('/login-ugb');
})->name('logout.ugb');

Route::get('/mes-emprunts-uad', [EtudiantController::class, 'mesEmprunts'])->name('mes.emprunts.uad');
Route::post('/emprunter-uad', [EtudiantController::class, 'emprunter'])->name('emprunter.uad');


