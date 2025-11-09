<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController; 

/*
|--------------------------------------------------------------------------
| API Routes for Task Management
|--------------------------------------------------------------------------
|
| এই ফাইলটি সব API রুট ধারণ করে। 'tasks' রাউটগুলি 
| 'auth:sanctum' মিডলওয়্যারের মাধ্যমে সুরক্ষিত।
|
*/

// =======================================================
// ১. প্রমাণীকরণ রুট (Authentication Routes)
// (এগুলো সেশন নির্ভর মিডলওয়্যার ব্যবহার করে, যা সাধারণত web.php তে থাকে। 
// API-এর জন্য এগুলোকে সেশন-মুক্ত (stateless) লজিক ব্যবহার করা উচিত, 
// তবে আপনার অনুরোধ অনুযায়ী লজিক অপরিবর্তিত রাখা হয়েছে।)
// =======================================================

// রেজিস্ট্রেশন রুট
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest'); 

// লগইন রুট
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest'); 


// =======================================================
// ২. সুরক্ষিত রুট (Protected Routes - Sanctum টোকেন প্রয়োজন)
// =======================================================

Route::middleware(['auth:sanctum'])->group(function () {
    
    // লগআউট রুট (টোকেন বাতিল করে)
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    // বর্তমানে লগইন করা ইউজারের তথ্য দেখার জন্য
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // টাস্ক ম্যানেজমেন্ট CRUD রুট (আপনার পুরানো ফাইল থেকে নেওয়া হয়েছে)
    // Method: GET, POST, GET/{task}, PUT/PATCH/{task}, DELETE/{task}
    Route::resource('tasks', TaskController::class)->except(['create', 'edit']);
    
    // কাস্টম এন্ডপয়েন্ট: স্ট্যাটাস অনুযায়ী টাস্ক ফিল্টার করা: /api/tasks/filter/{status}
    Route::get('tasks/filter/{status}', [TaskController::class, 'index'])
        ->whereIn('status', ['pending', 'in-progress', 'completed'])
        ->name('tasks.filter');
});
