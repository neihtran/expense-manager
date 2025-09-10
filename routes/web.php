<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SavingController;
use App\Http\Controllers\NotificationController;

Route::get('/', function(){ return redirect()->route('dashboard'); });

Route::middleware(['auth'])->group(function(){
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    Route::resource('expenses', ExpenseController::class)->except(['show']);
    Route::get('expenses-export', [ExpenseController::class,'exportCsv'])->name('expenses.export');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('savings', SavingController::class)->except(['show']);

    Route::get('notifications', [NotificationController::class,'index'])->name('notifications.index');
    Route::post('notifications/{note}/read', [NotificationController::class,'markRead'])->name('notifications.read');
});
