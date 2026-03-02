<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TicketController;
use App\Models\TicketModel;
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

// Route::get('/', function () {
//     return view('welcome');
// });

// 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

//login route
Route::get('/login',[LoginController::class,'handleLogin'])->name('login');
Route::post('/login/auth',[LoginController::class,'authentication']);
Route::post('/logout',[LoginController::class,'logout']);

//ticket route
Route::get('/',[TicketController::class,'index'])->middleware('role:admin,user');
Route::get('/raiseTicket',[TicketController::class,'create'])->middleware('role:admin,user');
Route::get('/showTicket/{tickets}',[TicketController::class,'show'])->middleware('role:admin,user');
Route::post('/storeTicket',[TicketController::class,'store'])->middleware('role:admin,user');
Route::get('/ticket/{tickets}/edit',[TicketController::class,'edit'])->middleware('role:admin');
Route::put('/update/{tickets}',[TicketController::class,'update'])->middleware('role:admin');
Route::delete('/ticket/delete/{tickets}',[TicketController::class,'destroy'])->middleware('role:admin');

//Notification Route
Route::get('/notification',[NotificationController::class,'noti'])->middleware('role:admin,user');
Route::get('/notification/count',[NotificationController::class,'countNotification'])->middleware('role:admin,user');
Route::put('/notification/markRead/{notification}',[NotificationController::class,'markRead'])->middleware('role:admin,user');
Route::put('/notification/markAllRead',[NotificationController::class,'markAllRead'])->middleware('role:admin,user');
Route::delete('/notification/delete/{notification}',[NotificationController::class,'destroy'])->middleware('role:admin,user');



