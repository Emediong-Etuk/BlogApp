<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

Route::controller(AuthController::class)->group(function(){
    Route::post('signup','signup');
    Route::post('email/resend', 'signup')->middleware('throttle:otp');
    Route::post('email/verify','verifyEmail');
    Route::post('login','login');
    Route::post('login/oauth','oauthLogin');
    Route::post('reset/get-token','getPasswordResetToken');
    Route::post('reset/verify-token','validateResetToken');
    Route::post('reset/resend-token','getPasswordResetToken')->middleware('throttle:otp');
});


Route::middleware('auth:sanctum')->prefix('post')->group(function () {
    Route::controller(PostController::class)->group(function(){
        Route::post('create','create');
        Route::post('publish/{post}','publishPost');
        Route::get('all','getAllPosts');
        Route::get('single/{post}','getSinglePost');
        Route::put('update/{post}','updatePost');
        Route::delete('delete/{post}','deletePost');
        
        
    });

    Route::controller(CommentController::class)->group(function(){
        Route::post('{post}/comment/add','addComment');
        Route::post('comment/{comment}/edit','editComment');
        Route::delete('comment/{coment}/delete','deleteComment');
    });

});
Route::post('search',[PostController::class,'searchPosts']);
