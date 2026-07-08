<?php

use Illuminate\Support\Facades\Route;
use Modules\Payroll\Http\Controllers\PayrollController;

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

Route::group(['middleware' => 'auth'], function () {
    // Redirect the experimental payroll module to the working attendance payroll tab
    Route::get('/payroll', function () {
        return redirect('/attendance?tab=payroll');
    });
    // Keep the resource just in case other routes are needed but point the index away
    Route::resource('payroll', PayrollController::class)->except(['index'])->names('payroll');
});
