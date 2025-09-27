<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('attraction', App\Http\Controllers\AttractionController::class)
    ->parameters(['attraction' => 'attraction']);
Route::resource('criteria', App\Http\Controllers\CriteriaController::class)
    ->parameters(['criteria' => 'criteria']);
Route::resource('criteria.subcriteria', App\Http\Controllers\SubcriteriaController::class)
    ->parameters(['criteria' => 'criteria', 'subcriteria' => 'subcriteria']);
Route::resource('score', App\Http\Controllers\ScoreController::class)
    ->parameters(['attraction' => 'attraction']);
