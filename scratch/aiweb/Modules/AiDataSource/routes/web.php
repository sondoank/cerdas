<?php

use Illuminate\Support\Facades\Route;
use Modules\AiDataSource\Http\Controllers\AiDataSourceController;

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
    Route::resource('ai-data-source', AiDataSourceController::class)->names('aidatasource');
});
