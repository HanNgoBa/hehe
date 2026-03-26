<?php

use App\Http\Middleware\CheckAdmin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\EmbedController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');

Route::get('/terms', function () {
    return view('terms');
})->name('terms');

Route::get('/demo', function () {
    return view('demo');
})->name('demo');

Route::get('/how-work', function () {
    return view('how-work');
})->name('how-work');

// Router Embed Code
Route::get('/embed-sl', [EmbedController::class, 'getMap']);
Route::get('/stores', [EmbedController::class, 'getStores']);

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'loginView'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'registerView']);
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [StoreController::class , 'get_stores'])->name('dashboard');

    Route::get('/edit-user', function () {
        return view('edit_user');
    });

    Route::get('/setting', function () {
        $plans = \App\Models\Plan::where('is_active', true)->orderBy('price', 'asc')->get();
        return view('setting-page', compact('plans'));
    })->name('setting');

    Route::post('/setting/subscribe', [UserController::class, 'subscribePlan'])->name('user.plan.subscribe');

    Route::get('/plan-history', function () {
        $histories = auth()->user()->planHistories()->with(['oldPlan', 'newPlan', 'changedBy'])->get();
        return view('plan-history', compact('histories'));
    });

    Route::get('/the-studio', function () {
        return view('the-studio');
    });

    // Router Store
    Route::post('/stores', [StoreController::class , 'store'])->name('store.create');
    Route::delete('/stores/{id}', [StoreController::class , 'destroy'])->name('store.destroy');
    Route::post('/settings', [StoreController::class , 'saveSettings'])->name('settings.save');

    // Import file CSV
    Route::get('/stores/import', function () {
        return view('import-csv');
    });
    Route::post('/stores/import', [StoreController::class, 'importCSV'])->name('stores.import');

    // Router Logout & Password
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::put('/user/password', [AuthController::class, 'updatePassword'])->name('user.password.update');
});

Route::middleware(['auth', CheckAdmin::class])->group(function () { 
    // Router Admin Dashboard
    Route::get('/admin', function () {
        return redirect()->route('admin.dashboard');
    });
    
    Route::get('/admin/dashboard', function () {
        return view('admin/dashboard');
    })->name('admin.dashboard');

    // Router Users
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');

    Route::get('/admin/users/create', [UserController::class, 'viewCreate']);
    Route::post('/admin/users/create', [UserController::class, 'create'])->name('users.create');

    Route::get('/admin/users/update/{id}', [UserController::class, 'viewUpdate']);
    Route::post('/admin/users/update/{id}', [UserController::class, 'update'])->name('users.update');

    Route::post('/admin/users/delete/{id}', [UserController::class, 'delete'])->name('users.delete');

    // Router Plans
    Route::get('/admin/plans', [PlanController::class, 'index'])->name('plans.index');

    Route::get('/admin/plans/create', [PlanController::class, 'viewCreate']);
    Route::post('/admin/plans/create', [PlanController::class, 'create'])->name('plans.create');

    Route::get('/admin/plans/update/{id}', [PlanController::class, 'viewUpdate']);
    Route::post('/admin/plans/update/{id}', [PlanController::class, 'update'])->name('plans.update');

    Route::post('/admin/plans/delete/{id}', [PlanController::class, 'delete'])->name('plans.delete');
});