<?php

use Illuminate\Support\Facades\Route;
use Modules\Api\Http\Controllers\TaskController;

Route::prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'actionList']);
    Route::post('/', [TaskController::class, 'actionCreate']);
    Route::put('/{id}/status', [TaskController::class, 'actionChangeStatus']);
    Route::post('/{id}/comments', [TaskController::class, 'actionAddComment']);
    Route::get('/{id}', [TaskController::class, 'actionView']);
});