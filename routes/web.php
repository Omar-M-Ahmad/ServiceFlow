<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrganizationSettingsController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequestAttachmentController;
use App\Http\Controllers\RequestMessageController;
use App\Http\Controllers\ServiceRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');
Route::get('/sitemap.xml', fn () => response()->view('sitemap')->header('Content-Type', 'application/xml; charset=UTF-8'))->name('sitemap');

Route::middleware('guest')->group(function (): void {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::resource('requests', ServiceRequestController::class)->except(['destroy'])
        ->parameters(['requests' => 'serviceRequest']);
    Route::delete('requests/{serviceRequest}', [ServiceRequestController::class, 'destroy'])
        ->middleware('demo.readonly')
        ->name('requests.destroy');

    Route::patch('requests/{serviceRequest}/status', [ServiceRequestController::class, 'updateStatus'])
        ->name('requests.status');
    Route::patch('requests/{serviceRequest}/assign', [ServiceRequestController::class, 'assign'])
        ->name('requests.assign');

    Route::post('requests/{serviceRequest}/messages', [RequestMessageController::class, 'store'])
        ->name('requests.messages.store');

    Route::post('requests/{serviceRequest}/attachments', [RequestAttachmentController::class, 'store'])
        ->name('requests.attachments.store');
    Route::get('requests/{serviceRequest}/attachments/{attachment}', [RequestAttachmentController::class, 'download'])
        ->name('requests.attachments.download');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->middleware('demo.readonly')->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->middleware('demo.readonly')->name('profile.password');

    Route::prefix('admin')->name('admin.')->middleware(['role:admin', 'demo.readonly'])->group(function (): void {
        Route::get('analytics', AnalyticsController::class)->name('analytics');

        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('customers/{user}', [CustomerController::class, 'show'])->name('customers.show');
        Route::get('customers/{user}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('customers/{user}', [CustomerController::class, 'update'])->name('customers.update');

        Route::get('staff', [StaffController::class, 'index'])->name('staff.index');
        Route::get('staff/create', [StaffController::class, 'create'])->name('staff.create');
        Route::post('staff', [StaffController::class, 'store'])->name('staff.store');
        Route::get('staff/{user}/edit', [StaffController::class, 'edit'])->name('staff.edit');
        Route::put('staff/{user}', [StaffController::class, 'update'])->name('staff.update');

        Route::resource('categories', ServiceCategoryController::class)->except(['show']);

        Route::get('settings', [OrganizationSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [OrganizationSettingsController::class, 'update'])->name('settings.update');
    });
});
