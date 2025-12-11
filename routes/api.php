<?php

use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\FirstController;
use App\Http\Controllers\Api\UserManagementController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\SubNoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/hi', function () {
    dd(vars: 'welcome');
});

Route::apiResource('/first', FirstController::class);  

// //Route::get('/notes/{id}', [NoteController::class, 'show']);
// Route::get('/notes', [NoteController::class, 'index']);
// Route::post('/notes', [NoteController::class, 'store']);
// Route::put('/notes/{id}', [NoteController::class, 'update']);
// Route::delete('/notes/{id}', [NoteController::class, 'destroy']);
    
Route::apiResource('/notes', NoteController::class);  
Route::apiResource('/sub-notes', SubNoteController::class);  

Route::get('users/{user}/note', [UserManagementController::class, 'getUserNotes']);  
Route::apiResource('/users', UserManagementController::class);  
Route::apiResource('/comments', CommentController::class)->except(['index', 'show']);