<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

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
// Route::resource('employee',EmployeeController::class);
Route::controller(EmployeeController::class)->group(function (){
    Route::get('employees','index');
    Route::get('employees/create','create');
    Route::post('employees','store');
    Route::get('employees/{id}/show','show');
    Route::get('employees/{id}/edit','edit');
    Route::put('employees/{id}','update');
    Route::delete('employees/{id}','destroy');
});