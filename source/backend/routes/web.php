<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\SavingController;
use App\Http\Controllers\InvestmentController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

          Route::resource('incomes', IncomeController::class);

          Route::resource('expenses', ExpenseController::class);

          Route::resource('budgets', BudgetController::class);

          Route::resource('debts', DebtController::class);

          Route::resource('savings', SavingController::class);

          Route::resource('investments', InvestmentController::class);
          


          
         
       //  Route::get('/incomes', function () {
  //  return 'Income Route OK';
// })->name('incomes.index');

Route::get('/incomes', [IncomeController::class, 'index'])
    ->name('incomes.index');

Route::get('/incomes/create', [IncomeController::class, 'create'])
    ->name('incomes.create');

    Route::post('/incomes', [IncomeController::class, 'store'])
    ->name('incomes.store');



});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';