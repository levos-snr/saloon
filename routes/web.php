<?php
// FILE PATH: routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ArConsultationController;
use App\Http\Controllers\NotificationController;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\RoleMiddleware;

// ─── Public ───────────────────────────────────────────────────────────────────
Route::get('/',      fn() => view('home'))->name('home');
Route::get('/about', fn() => view('about'))->name('about');

// ─── Auth ─────────────────────────────────────────────────────────────────────
Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login'])->name('login.submit');
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/logout',    [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->middleware(AuthMiddleware::class)
    ->name('dashboard');

Route::get('/media/{path}', [ArConsultationController::class, 'media'])
    ->where('path', '.*')
    ->middleware(AuthMiddleware::class)
    ->name('media.show');

// ─── Admin ────────────────────────────────────────────────────────────────────
Route::middleware([AuthMiddleware::class, RoleMiddleware::class . ':0'])
    ->prefix('admin')->name('admin.')->group(function () {

    Route::get('/home', [AdminController::class, 'home'])->name('home');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // Customers
    Route::get('/customers',                  [AdminController::class, 'viewCustomers'])->name('customers.view');
    Route::get('/customers/{id}',             [AdminController::class, 'viewCustomer'])->name('customers.detail');
    Route::post('/customers/{id}/toggle',     [AdminController::class, 'toggleCustomerStatus'])->name('customers.toggle');
    Route::delete('/customers/{id}',          [AdminController::class, 'deleteCustomer'])->name('customers.delete');

    // Staff
    Route::get('/staff',                      [AdminController::class, 'viewStaff'])->name('staff.view');
    Route::get('/staff/add',                  [AdminController::class, 'addStaffForm'])->name('staff.add');
    Route::post('/staff',                     [AdminController::class, 'storeStaff'])->name('staff.store');
    Route::get('/staff/{id}',                 [AdminController::class, 'viewStaffMember'])->name('staff.detail');
    Route::get('/staff/{id}/edit',            [AdminController::class, 'editStaffForm'])->name('staff.edit');
    Route::put('/staff/{id}',                 [AdminController::class, 'updateStaff'])->name('staff.update');
    Route::post('/staff/{id}/toggle',         [AdminController::class, 'toggleStaffStatus'])->name('staff.toggle');
    Route::post('/staff/{id}/reset-password', [AdminController::class, 'resetStaffPassword'])->name('staff.reset-password');
    Route::delete('/staff/{id}',              [AdminController::class, 'deleteStaff'])->name('staff.delete');

    // Appointments
    Route::get('/appointments',               [AdminController::class, 'viewAppointments'])->name('appointments.view');
    Route::put('/appointments/{id}/status',   [AdminController::class, 'updateAppointmentStatus'])->name('appointments.status');
    Route::delete('/appointments/{id}',       [AdminController::class, 'deleteAppointment'])->name('appointments.delete');

    // Leaves
    Route::get('/leaves',                     [AdminController::class, 'viewLeaves'])->name('leaves.view');
    Route::post('/leaves/{id}/approve',       [AdminController::class, 'approveLeave'])->name('leaves.approve');
    Route::post('/leaves/{id}/reject',        [AdminController::class, 'rejectLeave'])->name('leaves.reject');
    Route::delete('/leaves/{id}',             [AdminController::class, 'deleteLeave'])->name('leaves.delete');

    // Feedback
    Route::get('/feedback',                   [AdminController::class, 'viewFeedback'])->name('feedback.view');
    Route::post('/feedback/{id}/publish',     [AdminController::class, 'publishFeedback'])->name('feedback.publish');
    Route::post('/feedback/{id}/unpublish',   [AdminController::class, 'unpublishFeedback'])->name('feedback.unpublish');
    Route::delete('/feedback/{id}',           [AdminController::class, 'deleteFeedback'])->name('feedback.delete');

    // Service Categories
    Route::get('/service-categories',         [AdminController::class, 'viewServiceCategories'])->name('service.categories');
    Route::get('/service-categories/add',     [AdminController::class, 'addCategoryForm'])->name('service.category.add');
    Route::post('/service-categories',        [AdminController::class, 'storeCategory'])->name('service.category.store');
    Route::get('/service-categories/{id}/edit',[AdminController::class, 'editCategoryForm'])->name('service.category.edit');
    Route::put('/service-categories/{id}',    [AdminController::class, 'updateCategory'])->name('service.category.update');
    Route::delete('/service-categories/{id}',[AdminController::class, 'deleteCategory'])->name('service.category.delete');

    // Services
    Route::get('/services',                   [AdminController::class, 'viewServices'])->name('services.view');
    Route::get('/services/add',               [AdminController::class, 'addServiceForm'])->name('services.add');
    Route::post('/services',                  [AdminController::class, 'storeService'])->name('services.store');
    Route::get('/services/{id}/edit',         [AdminController::class, 'editServiceForm'])->name('services.edit');
    Route::put('/services/{id}',              [AdminController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{id}',           [AdminController::class, 'deleteService'])->name('services.delete');

    // Items
    Route::get('/items',                      [AdminController::class, 'viewItems'])->name('items.view');
    Route::get('/items/add',                  [AdminController::class, 'addItemForm'])->name('items.add');
    Route::post('/items',                     [AdminController::class, 'storeItem'])->name('items.store');
    Route::get('/items/{id}/edit',            [AdminController::class, 'editItemForm'])->name('items.edit');
    Route::put('/items/{id}',                 [AdminController::class, 'updateItem'])->name('items.update');
    Route::delete('/items/{id}',              [AdminController::class, 'deleteItem'])->name('items.delete');

    // Brands
    Route::get('/brands',                     [AdminController::class, 'viewBrands'])->name('brands.view');
    Route::get('/brands/add',                 [AdminController::class, 'addBrandForm'])->name('brands.add');
    Route::post('/brands',                    [AdminController::class, 'storeBrand'])->name('brands.store');
    Route::get('/brands/{id}/edit',           [AdminController::class, 'editBrandForm'])->name('brands.edit');
    Route::put('/brands/{id}',                [AdminController::class, 'updateBrand'])->name('brands.update');
    Route::delete('/brands/{id}',             [AdminController::class, 'deleteBrand'])->name('brands.delete');

    // Item Categories
    Route::get('/item-categories',            [AdminController::class, 'viewItemCategories'])->name('item-categories.view');
    Route::get('/item-categories/add',        [AdminController::class, 'addItemCategoryForm'])->name('item-categories.add');
    Route::post('/item-categories',           [AdminController::class, 'storeItemCategory'])->name('item-categories.store');
    Route::get('/item-categories/{id}/edit',  [AdminController::class, 'editItemCategoryForm'])->name('item-categories.edit');
    Route::put('/item-categories/{id}',       [AdminController::class, 'updateItemCategory'])->name('item-categories.update');
    Route::delete('/item-categories/{id}',    [AdminController::class, 'deleteItemCategory'])->name('item-categories.delete');

    // Bills & Purchases
    Route::get('/bills',                      [AdminController::class, 'viewBills'])->name('bills.view');
    Route::put('/bills/{id}/status',          [AdminController::class, 'updateBillStatus'])->name('bills.status');
    Route::get('/purchases',                  [AdminController::class, 'viewPurchases'])->name('purchases.view');
    Route::put('/purchases/{id}/status',      [AdminController::class, 'updatePurchaseStatus'])->name('purchases.status');
});

// ─── Customer ─────────────────────────────────────────────────────────────────
Route::middleware([AuthMiddleware::class, RoleMiddleware::class . ':1'])
    ->prefix('customer')->name('customer.')->group(function () {

    Route::get('/home',            [CustomerController::class, 'home'])->name('home');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::get('/profile',         [CustomerController::class, 'viewProfile'])->name('profile.view');
    Route::get('/profile/gallery', [CustomerController::class, 'viewGallery'])->name('profile.gallery');
    Route::post('/offers/{id}/redeem', [CustomerController::class, 'redeemOffer'])->name('offers.redeem');
    Route::get('/profile/edit',    [CustomerController::class, 'editProfileForm'])->name('profile.edit');
    Route::put('/profile',         [CustomerController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [CustomerController::class, 'changePasswordForm'])->name('password.form');
    Route::post('/change-password',[CustomerController::class, 'changePassword'])->name('password.update');
    Route::delete('/account',      [CustomerController::class, 'deleteAccount'])->name('account.delete');

    Route::get('/services',             [CustomerController::class, 'viewServices'])->name('services.view');
    Route::get('/appointments',         [CustomerController::class, 'viewAppointments'])->name('appointments.view');
    Route::get('/appointments/book',    [CustomerController::class, 'bookAppointmentForm'])->name('appointments.create');
    Route::post('/appointments',        [CustomerController::class, 'storeAppointment'])->name('appointments.store');
    Route::delete('/appointments/{id}', [CustomerController::class, 'cancelAppointment'])->name('appointments.cancel');

    Route::get('/items',        [CustomerController::class, 'viewItems'])->name('items.view');
    Route::get('/items/{id}',   [CustomerController::class, 'viewItemDetail'])->name('items.detail');
    Route::get('/cart',         [CustomerController::class, 'viewCart'])->name('cart.view');
    Route::post('/cart/add',    [CustomerController::class, 'addToCart'])->name('cart.add');
    Route::delete('/cart/{id}', [CustomerController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/checkout',    [CustomerController::class, 'checkout'])->name('checkout');

    Route::get('/purchases',    [CustomerController::class, 'viewPurchases'])->name('purchases.view');
    Route::get('/bills',        [CustomerController::class, 'viewBills'])->name('bills.view');
    Route::post('/payment',     [CustomerController::class, 'processPayment'])->name('payment.process');

    Route::get('/feedback',            [CustomerController::class, 'viewFeedback'])->name('feedback.view');
    Route::get('/feedback/create',     [CustomerController::class, 'createFeedbackForm'])->name('feedback.create');
    Route::post('/feedback',           [CustomerController::class, 'storeFeedback'])->name('feedback.store');
    Route::get('/feedback/{id}/edit',  [CustomerController::class, 'editFeedbackForm'])->name('feedback.edit');
    Route::put('/feedback/{id}',       [CustomerController::class, 'updateFeedback'])->name('feedback.update');
    Route::delete('/feedback/{id}',    [CustomerController::class, 'deleteFeedback'])->name('feedback.delete');

    // AR Consultations
    Route::get('/ar-consultations',                [ArConsultationController::class, 'customerIndex'])->name('ar.index');
    Route::post('/ar-consultations',               [ArConsultationController::class, 'customerStore'])->name('ar.store');
    Route::post('/ar-consultations/{id}/generate', [ArConsultationController::class, 'customerGenerate'])->middleware('throttle:5,1')->name('ar.generate');
    Route::get('/ar-consultations/{id}/book',      [ArConsultationController::class, 'customerUseForBooking'])->name('ar.book');

});

// ─── Staff ────────────────────────────────────────────────────────────────────
Route::middleware([AuthMiddleware::class, RoleMiddleware::class . ':2'])
    ->prefix('staff')->name('staff.')->group(function () {

    Route::get('/home',            [StaffController::class, 'home'])->name('home');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::get('/profile',         [StaffController::class, 'viewProfile'])->name('profile.view');
    Route::get('/profile/edit',    [StaffController::class, 'editProfileForm'])->name('profile.edit');
    Route::put('/profile',         [StaffController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [StaffController::class, 'changePasswordForm'])->name('password.form');
    Route::post('/change-password',[StaffController::class, 'changePassword'])->name('password.update');

    Route::get('/appointments',              [StaffController::class, 'viewAppointments'])->name('appointments.view');
    Route::put('/appointments/{id}/status',  [StaffController::class, 'updateAppointmentStatus'])->name('appointments.status');
    Route::post('/appointments/{id}/transformations', [StaffController::class, 'storeTransformation'])->name('appointments.transformations.store');

    Route::get('/services', [StaffController::class, 'viewServices'])->name('services.view');

    Route::get('/leaves',        [StaffController::class, 'viewLeaves'])->name('leaves.view');
    Route::get('/leave/apply',   [StaffController::class, 'applyLeaveForm'])->name('leave.apply');
    Route::post('/leave',        [StaffController::class, 'storeLeave'])->name('leave.store');
    Route::delete('/leave/{id}', [StaffController::class, 'deleteLeave'])->name('leave.delete');

    Route::get('/feedback',            [StaffController::class, 'viewFeedback'])->name('feedback.view');
    Route::get('/feedback/create',     [StaffController::class, 'createFeedbackForm'])->name('feedback.create');
    Route::post('/feedback',           [StaffController::class, 'storeFeedback'])->name('feedback.store');
    Route::get('/feedback/{id}/edit',  [StaffController::class, 'editFeedbackForm'])->name('feedback.edit');
    Route::put('/feedback/{id}',       [StaffController::class, 'updateFeedback'])->name('feedback.update');
    Route::delete('/feedback/{id}',    [StaffController::class, 'deleteFeedback'])->name('feedback.delete');

    Route::get('/items', [StaffController::class, 'viewItems'])->name('items.view');

    // AR Consultations
    Route::get('/ar-consultations',                [ArConsultationController::class, 'staffIndex'])->name('ar.index');
    Route::post('/ar-consultations/{id}/process',  [ArConsultationController::class, 'staffProcess'])->middleware('throttle:5,1')->name('ar.process');

});
Route::middleware([AuthMiddleware::class, RoleMiddleware::class . ':0'])
    ->prefix('admin')->name('admin.')->group(function () {
    // AR Consultations
    Route::get('/ar-consultations',          [ArConsultationController::class, 'adminIndex'])->name('ar.index');
    Route::post('/ar-consultations/feature', [ArConsultationController::class, 'adminToggleFeature'])->name('ar.feature');
    Route::delete('/ar-consultations/{id}',  [ArConsultationController::class, 'adminDelete'])->name('ar.delete');
});
