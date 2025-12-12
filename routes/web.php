<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EcheancierController;
use App\Http\Controllers\BeneficiaireController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServiceController;

/*BeneficiaireController
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/login',[UserController::class,'create'])->name('login');
Route::post('',[UserController::class,'store'])->name('utilisateurs.store');

Route::middleware('auth')->group(function (){
        Route::get('/',[UserController::class,'index'])->name('index');
        Route::post('/logout',[UserController::class,'logout'])->name('logout');
        Route::get('/echeanciers',[EcheancierController::class,'index'])->name('echeanciers.index');
        Route::get('/echeanciers/create',[EcheancierController::class,'create'])->name('echeanciers.create');
        Route::post('/echeanciers',[EcheancierController::class,'store'])->name('echeanciers.store');
        Route::get('/echeanciers/{echeancier}',[EcheancierController::class,'show'])->name('echeanciers.show');
        Route::get('/echeanciers/{echeancier}/edit',[EcheancierController::class,'edit'])->name('echeanciers.edit');
        Route::put('/echeanciers/{echeancier}',[EcheancierController::class,'update'])->name('echeanciers.update');
        Route::delete('/echeanciers/{echeancier}',[EcheancierController::class,'destroy'])->name('echeanciers.destroy');
        Route::get('/echeanciers/echeancier/encours',[EcheancierController::class,'encours'])->name('echeanciers.encours');
        Route::get('/echeanciers/echeancier/payer',[EcheancierController::class,'payer'])->name('echeanciers.payer');


        /* Type de Contrat  */
        Route::get('/beneficiaire',[BeneficiaireController::class,'index'])->name('beneficiaire.index');
        Route::get('/beneficiaire/create',[BeneficiaireController::class,'create'])->name('beneficiaire.create');
        Route::post('/beneficiaire',[BeneficiaireController::class,'store'])->name('beneficiaire.store');
        Route::get('/beneficiaire/{beneficiaire}',[BeneficiaireController::class,'show'])->name('beneficiaire.show');

        /* Service  */
        Route::get('/service',[ServiceController::class,'index'])->name('service.index');
        Route::get('/service/create',[ServiceController::class,'create'])->name('service.create');
        Route::post('/service',[ServiceController::class,'store'])->name('service.store');
        Route::get('/service/{service}',[ServiceController::class,'show'])->name('service.show');       
        

        /* Admin */
        Route::get('/users',[AdminController::class,'index'])->name('users.index');
        Route::get('/users/create',[AdminController::class,'create'])->name('users.create');
        Route::post('/users',[AdminController::class,'store'])->name('users.store');

        /* Mail */
        Route::get('/mails',[BeneficiaireController::class,'mails'])->name('contrats.mails');



});

