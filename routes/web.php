<?php
// FILE PATH: routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StaffController;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\RoleMiddleware;

// ─── Public pages ─────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

// ─── Authentication ───────────────────────────────────────────────────────────
Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login'])->name('login.submit');
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/logout',    [AuthController::class, 'logout'])->name('logout');

// ─── Dashboard (role-based redirect) ─────────────────────────────────────────
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->middleware(AuthMiddleware::class)
    ->name('dashboard');

// ─── Admin ────────────────────────────────────────────────────────────────────
Route::middleware([AuthMiddleware::class, RoleMiddleware::class . ':0'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/home', [AdminController::class, 'home'])->name('home');

    // Customers
    Route::get('/customers',               [AdminController::class, 'viewCustomers'])->name('customers.view');
    Route::post('/customers/{id}/approve', [AdminController::class, 'approveCustomer'])->name('customers.approve');
    Route::delete('/customers/{id}',       [AdminController::class, 'deleteCustomer'])->name('customers.delete');

    // Staff
    Route::get('/staff',           [AdminController::class, 'viewStaff'])->name('staff.view');
    Route::get('/staff/add',       [AdminController::class, 'addStaffForm'])->name('staff.add');
    Route::post('/staff',          [AdminController::class, 'storeStaff'])->name('staff.store');
    Route::get('/staff/{id}/edit', [AdminController::class, 'editStaffForm'])->name('staff.edit');
    Route::put('/staff/{id}',      [AdminController::class, 'updateStaff'])->name('staff.update');
    Route::delete('/staff/{id}',   [AdminController::class, 'deleteStaff'])->name('staff.delete');

    // Leaves
    Route::get('/leaves',              [AdminController::class, 'viewLeaves'])->name('leaves.view');
    Route::post('/leaves/{id}/approve',[AdminController::class, 'approveLeave'])->name('leaves.approve');
    Route::post('/leaves/{id}/reject', [AdminController::class, 'rejectLeave'])->name('leaves.reject');

    // Appointments
    Route::get('/appointments',              [AdminController::class, 'viewAppointments'])->name('appointments.view');
    Route::post('/appointments/{id}/approve',[AdminController::class, 'approveAppointment'])->name('appointments.approve');

    // Feedback
    Route::get('/feedback',        [AdminController::class, 'viewFeedback'])->name('feedback.view');
    Route::delete('/feedback/{id}',[AdminController::class, 'deleteFeedback'])->name('feedback.delete');

    // Services
    Route::get('/services',           [AdminController::class, 'viewServices'])->name('services.view');
    Route::get('/services/add',       [AdminController::class, 'addServiceForm'])->name('services.add');
    Route::post('/services',          [AdminController::class, 'storeService'])->name('services.store');
    Route::get('/services/{id}/edit', [AdminController::class, 'editServiceForm'])->name('services.edit');
    Route::put('/services/{id}',      [AdminController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{id}',   [AdminController::class, 'deleteService'])->name('services.delete');

    // Items
    Route::get('/items',          [AdminController::class, 'viewItems'])->name('items.view');
    Route::get('/items/add',      [AdminController::class, 'addItemForm'])->name('items.add');
    Route::post('/items',         [AdminController::class, 'storeItem'])->name('items.store');
    Route::get('/items/{id}/edit',[AdminController::class, 'editItemForm'])->name('items.edit');
    Route::put('/items/{id}',     [AdminController::class, 'updateItem'])->name('items.update');
    Route::delete('/items/{id}',  [AdminController::class, 'deleteItem'])->name('items.delete');

    // Brands
    Route::get('/brands',           [AdminController::class, 'viewBrands'])->name('brands.view');
    Route::get('/brands/add',       [AdminController::class, 'addBrandForm'])->name('brands.add');
    Route::post('/brands',          [AdminController::class, 'storeBrand'])->name('brands.store');
    Route::get('/brands/{id}/edit', [AdminController::class, 'editBrandForm'])->name('brands.edit');
    Route::put('/brands/{id}',      [AdminController::class, 'updateBrand'])->name('brands.update');
    Route::delete('/brands/{id}',   [AdminController::class, 'deleteBrand'])->name('brands.delete');

    // Bills & Transactions
    Route::get('/bills',        [AdminController::class, 'viewBills'])->name('bills.view');
    Route::get('/transactions', [AdminController::class, 'viewTransactions'])->name('transactions.view');
});

// ─── Customer ─────────────────────────────────────────────────────────────────
Route::middleware([AuthMiddleware::class, RoleMiddleware::class . ':1'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

    Route::get('/home', [CustomerController::class, 'home'])->name('home');

    // Profile
    Route::get('/profile',         [CustomerController::class, 'viewProfile'])->name('profile.view');
    Route::get('/profile/edit',    [CustomerController::class, 'editProfileForm'])->name('profile.edit');
    Route::put('/profile',         [CustomerController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [CustomerController::class, 'changePasswordForm'])->name('password.form');
    Route::post('/change-password',[CustomerController::class, 'changePassword'])->name('password.update');
    Route::delete('/account',      [CustomerController::class, 'deleteAccount'])->name('account.delete');

    // Services & Appointments
    Route::get('/services',            [CustomerController::class, 'viewServices'])->name('services.view');
    Route::get('/appointments',        [CustomerController::class, 'viewAppointments'])->name('appointments.view');
    Route::get('/appointments/book',   [CustomerController::class, 'bookAppointmentForm'])->name('appointments.create');
    Route::post('/appointments',       [CustomerController::class, 'storeAppointment'])->name('appointments.store');
    Route::delete('/appointments/{id}',[CustomerController::class, 'cancelAppointment'])->name('appointments.cancel');

    // Shop
    Route::get('/items',       [CustomerController::class, 'viewItems'])->name('items.view');
    Route::get('/items/{id}',  [CustomerController::class, 'viewItemDetail'])->name('items.detail');
    Route::get('/cart',        [CustomerController::class, 'viewCart'])->name('cart.view');
    Route::post('/cart/add',   [CustomerController::class, 'addToCart'])->name('cart.add');
    Route::delete('/cart/{id}',[CustomerController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/checkout',   [CustomerController::class, 'checkout'])->name('checkout');

    // Purchases & Bills
    Route::get('/purchases', [CustomerController::class, 'viewPurchases'])->name('purchases.view');
    Route::get('/bills',     [CustomerController::class, 'viewBills'])->name('bills.view');
    Route::post('/payment',  [CustomerController::class, 'processPayment'])->name('payment.process');

    // Feedback
    Route::get('/feedback',           [CustomerController::class, 'viewFeedback'])->name('feedback.view');
    Route::get('/feedback/create',    [CustomerController::class, 'createFeedbackForm'])->name('feedback.create');
    Route::post('/feedback',          [CustomerController::class, 'storeFeedback'])->name('feedback.store');
    Route::get('/feedback/{id}/edit', [CustomerController::class, 'editFeedbackForm'])->name('feedback.edit');
    Route::put('/feedback/{id}',      [CustomerController::class, 'updateFeedback'])->name('feedback.update');
    Route::delete('/feedback/{id}',   [CustomerController::class, 'deleteFeedback'])->name('feedback.delete');
});

// ─── Staff ────────────────────────────────────────────────────────────────────
Route::middleware([AuthMiddleware::class, RoleMiddleware::class . ':2'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

    Route::get('/home', [StaffController::class, 'home'])->name('home');

    // Profile
    Route::get('/profile',         [StaffController::class, 'viewProfile'])->name('profile.view');
    Route::get('/profile/edit',    [StaffController::class, 'editProfileForm'])->name('profile.edit');
    Route::put('/profile',         [StaffController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [StaffController::class, 'changePasswordForm'])->name('password.form');
    Route::post('/change-password',[StaffController::class, 'changePassword'])->name('password.update');

    // Appointments
    Route::get('/appointments',             [StaffController::class, 'viewAppointments'])->name('appointments.view');
    Route::put('/appointments/{id}/status', [StaffController::class, 'updateAppointmentStatus'])->name('appointments.status');

    // Services
    Route::get('/services', [StaffController::class, 'viewServices'])->name('services.view');

    // Leaves
    Route::get('/leaves',        [StaffController::class, 'viewLeaves'])->name('leaves.view');
    Route::get('/leave/apply',   [StaffController::class, 'applyLeaveForm'])->name('leave.apply');
    Route::post('/leave',        [StaffController::class, 'storeLeave'])->name('leave.store');
    Route::delete('/leave/{id}', [StaffController::class, 'deleteLeave'])->name('leave.delete');

    // Feedback — full CRUD (parity with customer)
    Route::get('/feedback',           [StaffController::class, 'viewFeedback'])->name('feedback.view');
    Route::get('/feedback/create',    [StaffController::class, 'createFeedbackForm'])->name('feedback.create');
    Route::post('/feedback',          [StaffController::class, 'storeFeedback'])->name('feedback.store');
    Route::get('/feedback/{id}/edit', [StaffController::class, 'editFeedbackForm'])->name('feedback.edit');
    Route::put('/feedback/{id}',      [StaffController::class, 'updateFeedback'])->name('feedback.update');
    Route::delete('/feedback/{id}',   [StaffController::class, 'deleteFeedback'])->name('feedback.delete');

    // Items (read-only catalogue for staff)
    Route::get('/items', [StaffController::class, 'viewItems'])->name('items.view');
});
