<?php
use App\Http\Controllers\{AuthController, ProfileController, DashboardController, ItemController, DonorController, DonationController, CategoryController, ReportController, UserManagementController, ActivityLogController};
use App\Models\{Item, Donor, Donation, Category, User};
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', fn () => view('auth.form', ['register'=>false]))->name('login');
    Route::get('register', fn () => view('auth.form', ['register'=>true]))->name('register');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::middleware(['auth','active', \App\Http\Middleware\PantryResponses::class])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class,'update'])->name('profile.update');
    Route::get('items', [ItemController::class, 'index'])->name('items.index')->can('viewAny', Item::class);
    Route::get('items/create', [ItemController::class, 'create'])->name('items.create')->can('create', Item::class);
    Route::post('items', [ItemController::class, 'store'])->name('items.store')->can('create', Item::class);
    Route::get('items/{item}', [ItemController::class, 'show'])->name('items.show')->can('view', 'item');
    Route::get('items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit')->can('update', 'item');
    Route::put('items/{item}', [ItemController::class, 'update'])->name('items.update')->can('update', 'item');
    Route::delete('items/{item}', [ItemController::class, 'destroy'])->name('items.destroy')->can('delete', 'item');
    Route::get('donors', [DonorController::class, 'index'])->name('donors.index')->can('viewAny', Donor::class);
    Route::get('donors/create', [DonorController::class, 'create'])->name('donors.create')->can('create', Donor::class);
    Route::post('donors', [DonorController::class, 'store'])->name('donors.store')->can('create', Donor::class);
    Route::get('donors/{donor}', [DonorController::class, 'show'])->name('donors.show')->can('view', 'donor');
    Route::get('donors/{donor}/edit', [DonorController::class, 'edit'])->name('donors.edit')->can('update', 'donor');
    Route::put('donors/{donor}', [DonorController::class, 'update'])->name('donors.update')->can('update', 'donor');
    Route::delete('donors/{donor}', [DonorController::class, 'destroy'])->name('donors.destroy')->can('delete', 'donor');
    Route::get('donations', [DonationController::class, 'index'])->name('donations.index')->can('viewAny', Donation::class);
    Route::get('donations/create', [DonationController::class, 'create'])->name('donations.create')->can('create', Donation::class);
    Route::post('donations', [DonationController::class, 'store'])->name('donations.store')->can('create', Donation::class);
    Route::get('donations/{donation}', [DonationController::class, 'show'])->name('donations.show')->can('view', 'donation');
    Route::get('donations/{donation}/edit', [DonationController::class, 'edit'])->name('donations.edit')->can('update', 'donation');
    Route::put('donations/{donation}', [DonationController::class, 'update'])->name('donations.update')->can('update', 'donation');
    Route::delete('donations/{donation}', [DonationController::class, 'destroy'])->name('donations.destroy')->can('delete', 'donation');
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index')->can('viewAny', Category::class);
    Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create')->can('create', Category::class);
    Route::post('categories', [CategoryController::class, 'store'])->name('categories.store')->can('create', Category::class);
    Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit')->can('update', 'category');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update')->can('update', 'category');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy')->can('delete', 'category');
    Route::get('users', [UserManagementController::class, 'index'])->name('users.index')->can('viewAny', User::class);
    Route::get('users/create', [UserManagementController::class, 'create'])->name('users.create')->can('create', User::class);
    Route::post('users', [UserManagementController::class, 'store'])->name('users.store')->can('create', User::class);
    Route::get('users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit')->can('update', 'user');
    Route::put('users/{user}', [UserManagementController::class, 'update'])->name('users.update')->can('update', 'user');
    Route::delete('users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy')->can('delete', 'user');
    Route::middleware('role:admin,assistant_admin')->group(function () {
        Route::get('reports', [ReportController::class,'index'])->name('reports.index');
        Route::get('reports/export', [ReportController::class,'export'])->name('reports.export');
    });
    Route::get('activity', ActivityLogController::class)->middleware('role:admin')->name('activity.index');
});
