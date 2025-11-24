<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // Fix namespace import
use App\Http\Controllers\admin\AdminController;

Route::get('/', function () {
    return view('index');
});

Route::get('/index', [HomeController::class, 'index'])->name('index');  
Route::get('/ourJourney',[HomeController::class, 'ourJourney'])->name('ourJourney');
Route::get('/contact',[HomeController::class,'contact'])->name('contact');
Route::get('/feedback',[HomeController::class,'feedback'])->name('feedback');
Route::get('/mediPro',[HomeController::class,'mediPro'])->name('mediPro');
Route::get('/dmr',[HomeController::class,'dmr'])->name('dmr');
Route::get('/orci',[HomeController::class,'orci'])->name('orci');
Route::get('/choose_team',[HomeController::class,'choose_team'])->name('choose_team');
Route::get('/insight_Corner',[HomeController::class,'insight_Corner'])->name('insight_Corner');
Route::get('/career_page',[HomeController::class,'career_page'])->name('career_page');
Route::get('/career_details',[HomeController::class,'career_details'])->name('career_details');


//Admin
Route::get('admin/login', [AdminController::class, 'login'])->name('admin.login');

