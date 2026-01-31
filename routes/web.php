<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\advanced_calc;
use App\Http\Controllers\basic_calc;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BazaController;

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

Route::group(['namespace' => 'App\Http\Controllers'], function()
{  
    Route::get('/', 'PagesController@index')->name('pages.index');
    Route::get('/about', 'PagesController@about')->name('pages.about');
    Route::get('/characters', 'PagesController@characters')->name('pages.characters');
    Route::get('/basic_calculator', 'PagesController@basic_calculator')->name('pages.basic_calculator');
    Route::get('/advanced_calculator', 'PagesController@advanced_calculator')->name('pages.advanced_calculator');
    Route::get('/crud', 'PagesController@crud')->name('pages.crud');
    Route::get('/baza', [AuthorController::class, 'showAll'])->name('pages.baza');
    //Route::get('/baza', 'PagesController@baza')->name('pages.baza');

    Route::post('/basic_calculator', [basic_calc::class, 'calc']);

    Route::post('/advanced_calculator', [advanced_calc::class, 'acalc']);

    Route::post('/crud', [BazaController::class, 'addAuthor'])->name('addAuthor');
    Route::delete('/crud', [BazaController::class, 'deleteAuthor'])->name('deleteAuthor');
    Route::put('/crud', [BazaController::class, 'updateAuthor'])->name('updateAuthor');

    //Route::post('/crud', [BazaController::class, 'addPost'])->name('addPost');
    //Route::delete('/crud', [BazaController::class, 'deletePost'])->name('deletPost');
    //Route::put('/crud', [BazaController::class, 'updatePost'])->name('updatePost');

});

Route::get('/baza1', [BazaController::class, 'showAllAuthors']);
Route::get('/baza2', [BazaController::class, 'showAll']);
Route::get('/baza3', [BazaController::class, 'showAllComments']);
/*
Route::view("/basic_calculator", "basic_calculator");
Route::post('/basic_calculator', [basic_calc::class, 'calc']);

Route::view("/advanced_calculator", "advanced_calculator");
Route::post('/advanced_calculator', [advanced_calc::class, 'acalc']);
Route::post('/advanced_calculator', [advanced_calc::class, 'fcalc']);
*/