<?php

use App\Http\Controllers\AuthManage;
use App\Http\Controllers\TaskManager;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthManage::class, 'login'])->name('login');
Route::post('/login', [AuthManage::class, 'loginPost']);

Route::get('/register', [AuthManage::class, 'register'])->name('register');
Route::post('/register', [AuthManage::class, 'registerPost']);



Route::middleware('auth')->group(function(){

    Route::get('/', [TaskManager::class, 'taskList'])->name('home');
    Route::get('/task/add', [TaskManager::class, 'addTask'])->name('task.add');
    Route::post('/task/add', [TaskManager::class, 'addTaskPost'])->name('task.add.post');

    Route::get('/task/status/{id}', [TaskManager::class, 'taskStatusUpdated'])->name('task.status.updated');
    Route::get('/task/delete/{id}', [TaskManager::class, 'taskDelete'])->name('task.delete');

    Route::get('/logout', [AuthManage::class, 'logout'])->name('logout');
});