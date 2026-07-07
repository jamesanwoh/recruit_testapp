<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/features', [HomeController::class, 'features'])->name('features');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/register', [HomeController::class, 'register'])->name('register');
Route::get('/register_company', [HomeController::class, 'register2'])->name('register_company');
Route::get('/login', [HomeController::class, 'login'])->name('login');
Route::get('/login_company', [HomeController::class, 'login2'])->name('login_company');
Route::post('/create', [HomeController::class, 'create'])->name('create');
Route::post('/create2', [HomeController::class, 'create2'])->name('create2');
Route::post('/loginProcess', [HomeController::class, 'loginProcess'])->name('loginProcess');
Route::post('/loginProcess2', [HomeController::class, 'loginProcess2'])->name('loginProcess2');



Route::prefix('user')->name('user.')->middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
    Route::post('/addpicture', [UserController::class, 'addpicture'])->name('addpicture');
    
});

Route::prefix('recruiter')->name('recruiter.')->middleware(['auth', 'role:recruiter'])->group(function () {
    Route::get('/logout', [JobController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [JobController::class, 'dashboard'])->name('dashboard');
    Route::post('/createJob', [JobController::class, 'createJob'])->name('createJob');
    Route::get('/update/{id}', [JobController::class, 'update'])->name('update');
    Route::post('/edit', [JobController::class, 'updateEdit'])->name('edit');
    Route::delete('/delete/{id}', [JobController::class, 'delete'])->name('delete');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [UserController::class, 'user'])->name('admin');
});



//Route::post('/register', [AuthController::class, 'register']);