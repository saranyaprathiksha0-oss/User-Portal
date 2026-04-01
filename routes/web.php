<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserPersonalDetailController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Route::get('/',[UserPersonalDetailController::class,'view'])->name('view');
Route::get('/', function () {
    return view('user_personal_details');
});
Route::get('add', function () {
    return view('user_personal_details');
});

Route::post('/ajax/list',[UserPersonalDetailController::class,'Ajaxlist'])->name('ajax.list');
Route::post('/store',[UserPersonalDetailController::class,'store'])->name('store');
Route::get('/list',[UserPersonalDetailController::class,'list'])->name('list');
Route::get('ajax-pagination',[UserPersonalDetailController::class,'ajaxPagination'])->name('ajax.pagination');


//user personal details
