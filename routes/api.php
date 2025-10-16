<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\IssueController;
use App\Http\Controllers\Api\LabelController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

// Authenticated user info route
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Routes for authenticated users
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {

    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    Route::get('/me', [AuthController::class, 'me']);

    // Project routes
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::put('/projects/{project}', [ProjectController::class, 'update']);
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);
    Route::patch('/projects/{project}/status', [ProjectController::class, 'updateStatus']);
    Route::get('/projects/popular', [ProjectController::class, 'popular']);
    Route::get('/projects/{project}', [ProjectController::class, 'completedProject']);
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{projectId}', [ProjectController::class, 'show']);
    Route::post('/projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore'); // Restore soft-deleted
    Route::delete('/projects/{id}/force', [ProjectController::class, 'forceDelete'])->name('projects.forceDelete'); // Force delete

    // Task routes
    Route::post('/issues', [IssueController::class, 'store']);
    Route::put('/issues/{issue}', [IssueController::class, 'update']);
    Route::delete('/issues/{issue}', [IssueController::class, 'destroy']);
    Route::patch('/issues/{issue}/status', [IssueController::class, 'changeStatus']);
    Route::get('/issues/{id}', [IssueController::class, 'show']);
    Route::get('/projects/{projectId}/issues', [IssueController::class, 'projectTasks']);

    // Comment routes
    Route::post('/comments', [CommentController::class, 'store']);
    Route::put('/comments/{comment}', [CommentController::class, 'update']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
    Route::get('/comments', [CommentController::class, 'index']); // expects query ?type=project&id=1

    Route::apiResource('labels', LabelController::class);
    Route::post('issues/{issue}/labels', [LabelController::class, 'attachToIssue']);

    });
