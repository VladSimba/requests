<?php

use App\Http\Controllers\RequestController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\DispatcherController;

Route::get('/request/create',[RequestController::class,'create'])->name('requests.create');
Route::post('/request/store',[RequestController::class,'store'])->name('requests.store');

Route::get('/dispatcher',[DispatcherController::class,'index'])->name('dispatcher.index');
Route::post('/dispatcher/{repairRequest}/assign',[DispatcherController::class,'assignMaster'])->name('dispatcher.assign');
Route::post('/dispatcher/{repairRequest}/cancel',[DispatcherController::class,'cancelRequest'])->name('dispatcher.cancel');

Route::get('/master',[MasterController::class,'index']);
Route::post('/master/take/{repairRequest}',[MasterController::class,'take']);
Route::post('/master/finish/{repairRequest}',[MasterController::class,'finish']);
