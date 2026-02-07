<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttendancesController;

Route::controller(StudentsController::class)->group(function () {
  Route::post('/student/save', 'save');
  Route::get('/student/get', 'getData');
  Route::put('/student/update', 'Update');
  Route::delete('/student/delete/{id}','Delete');
});

Route::controller(AdminController::class)->group(function () {
  Route::post('/admin/save', 'save');
  Route::get('/admin/get', 'getData');
});

Route::controller(AttendancesController::class)->group(function () {
  Route::post('/attendances/save', 'save');
  Route::get('/attendances/get', 'getData');
  Route::put('/attendances/update', 'Update');
  Route::delete('/attendances/delete/{id}','Delete');
});