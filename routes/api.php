<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PublicController;
use App\Http\Controllers\Api\Admin\{UserController, ProjectController, ArticleController, DashboardController, YouTubeVideoController, ServiceController, ServiceRequestController, MessageController, ProfileController};

// 1. PUBLIC ENDPOINTS (Tanpa Login / Anonim)
Route::post('/login', [AuthController::class, 'login']);

Route::get('/projects', [PublicController::class, 'getProjects']);
Route::get('/youtube-videos', [PublicController::class, 'getYoutubeVideos']);
Route::get('/projects/{slug}', [PublicController::class, 'getProjectDetail']);
Route::get('/articles', [PublicController::class, 'getArticles']);
Route::get('/articles/{slug}', [PublicController::class, 'getArticleDetail']);
// Route::get('/youtube-videos', [PublicController::class, 'getVideos']);
Route::get('/services', [PublicController::class, 'getServices']);

Route::post('/service-requests', [PublicController::class, 'storeServiceRequest'])->middleware('throttle:3,1');
Route::post('/messages', [PublicController::class, 'storeMessage'])->middleware('throttle:3,1');

// 2. PROTECTED ADMIN CMS ENDPOINTS (Wajib Bearer Token)
Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/dashboard/stats', [DashboardController::class, 'index']);
    Route::middleware([\App\Http\Middleware\CekRoleAdmin::class])->group(function () {
        Route::apiResource('users', UserController::class);
    });
    Route::apiResource('profile', ProfileController::class);
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('articles', ArticleController::class);
    Route::apiResource('youtube-videos', YouTubeVideoController::class);
    Route::apiResource('services', ServiceController::class);
    
    Route::get('service-requests', [ServiceRequestController::class, 'index']);
    Route::patch('service-requests/{service_request}/status', [ServiceRequestController::class, 'updateStatus']);
    
    Route::get('messages', [MessageController::class, 'index']);
    Route::get('messages/{message}', [MessageController::class, 'show']);
    Route::delete('messages/{message}', [MessageController::class, 'destroy']);
});