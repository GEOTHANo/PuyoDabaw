<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\Manager\ManagerAvailabilityController;
use App\Http\Controllers\Manager\ManagerBookingController;
use App\Http\Controllers\Manager\ManagerCalendarController;
use App\Http\Controllers\Manager\ManagerChatController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Manager\ManagerPaymentController;
use App\Http\Controllers\Manager\ManagerPaymentMethodController;
use App\Http\Controllers\Manager\ManagerProfileController;
use App\Http\Controllers\Manager\ManagerSupportController;
use App\Http\Controllers\Manager\ManagerUnitController;
use App\Http\Controllers\PublicBookingChatController;
use App\Http\Controllers\PublicBookingCheckoutController;
use App\Http\Controllers\PublicBookingController;
use App\Http\Controllers\PublicBookingReviewController;
use App\Http\Controllers\PublicUnitController;
use App\Http\Controllers\Superadmin\SuperadminDashboardController;
use App\Http\Controllers\Superadmin\SuperadminManagerController;
use App\Http\Controllers\Superadmin\SuperadminSecurityLogController;
use App\Http\Controllers\Superadmin\SuperadminSettingsController;
use App\Http\Controllers\Superadmin\SuperadminSupportController;
use App\Http\Controllers\Superadmin\SuperadminTransactionLogController;
use App\Http\Controllers\Superadmin\SuperadminUnitTypeController;
use App\Http\Controllers\Support\LockedAccountSupportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Renter Facing Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicUnitController::class, 'index'])->name('home');
Route::get('/map', [PublicUnitController::class, 'map'])->name('units.map');
Route::get('/units/{unit}', [PublicUnitController::class, 'show'])->name('units.show');
Route::get('/units/{unit}/check-availability', [PublicUnitController::class, 'checkAvailability'])->name('units.check-availability');

// Booking submission (no user account required)
Route::post('/bookings', [PublicBookingController::class, 'store'])->name('bookings.store');

// Access code lookup & management
Route::get('/booking-access', [PublicBookingController::class, 'accessForm'])->name('bookings.access');
Route::post('/booking-access/verify', [PublicBookingController::class, 'verifyAccess'])->name('bookings.access.verify');
Route::post('/booking-access/resend', [PublicBookingController::class, 'resendCode'])->name('bookings.access.resend');

// Faster renter login via the downloadable Quick Access QR code
Route::get('/booking-access/qr/{token}', [PublicBookingController::class, 'qrLogin'])->name('bookings.access.qr');

// Protected booking tracking & payment via access verification session
Route::middleware('renter.access')->group(function () {
    Route::get('/booking-access/{reference}', [PublicBookingController::class, 'show'])->name('bookings.access.show');
    Route::get('/booking-access/{reference}/pay', [PublicBookingController::class, 'paymentPage'])->name('bookings.payment');
    Route::post('/booking-access/{reference}/pay', [PublicBookingController::class, 'submitPayment'])->name('bookings.payment.submit');

    // Renter <-> Manager conversation for this reservation
    Route::get('/booking-access/{reference}/messages', [PublicBookingChatController::class, 'index'])->name('bookings.access.messages');
    Route::post('/booking-access/{reference}/messages', [PublicBookingChatController::class, 'store'])->name('bookings.access.messages.store');

    // Renter's stay completion & security deposit refund destination
    Route::post('/booking-access/{reference}/checkout', [PublicBookingCheckoutController::class, 'store'])->name('bookings.checkout.store');

    // Renter's stay review, open only once the booking's payment is verified
    Route::post('/booking-access/{reference}/review', [PublicBookingReviewController::class, 'store'])->name('bookings.review.store');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register/manager', [AuthController::class, 'showRegisterManager'])->name('register.manager');
    Route::post('/register/manager', [AuthController::class, 'registerManager']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Locked Account Recovery Chat (public, token-based)
|--------------------------------------------------------------------------
*/
Route::prefix('account-locked')->name('locked.support.')->group(function () {
    Route::get('/', [LockedAccountSupportController::class, 'showForm'])->name('form');
    Route::post('/', [LockedAccountSupportController::class, 'start'])->middleware('throttle:10,60')->name('start');
    Route::get('/chat/{conversation:access_token}', [LockedAccountSupportController::class, 'chat'])->name('chat');
    Route::get('/chat/{conversation:access_token}/poll', [LockedAccountSupportController::class, 'poll'])->middleware('throttle:120,1')->name('poll');
    Route::post('/chat/{conversation:access_token}', [LockedAccountSupportController::class, 'store'])->middleware('throttle:30,1')->name('store');
});

/*
|--------------------------------------------------------------------------
| Manager Email Verification
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('email')->name('verify.email.')->group(function () {
    Route::get('/verify', [EmailVerificationController::class, 'show'])->name('show');
    Route::post('/verify', [EmailVerificationController::class, 'check'])->middleware('throttle:10,60')->name('check');
    Route::post('/verify/resend', [EmailVerificationController::class, 'resend'])->middleware('throttle:3,60')->name('resend');
});

/*
|--------------------------------------------------------------------------
| Manager Portal Routes
|--------------------------------------------------------------------------
*/
Route::prefix('manager')->name('manager.')->middleware(['auth', 'role:manager'])->group(function () {
    // Reachable while credentials are pending — it shows the approval status
    Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');

    // Direct superadmin support (available even before verification)
    Route::get('/support', [ManagerSupportController::class, 'index'])->name('support.index');
    Route::get('/support/poll', [ManagerSupportController::class, 'poll'])->middleware('throttle:120,1')->name('support.poll');
    Route::post('/support/messages', [ManagerSupportController::class, 'store'])->middleware('throttle:30,1')->name('support.store');

    // All other portal tools require superadmin-approved credentials
    Route::middleware('manager.verified')->group(function () {
        Route::get('/calendar', [ManagerCalendarController::class, 'index'])->name('calendar.index');

        // Manager profile & business details
        Route::get('/profile', [ManagerProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ManagerProfileController::class, 'update'])->name('profile.update');

        // Units management
        Route::resource('units', ManagerUnitController::class)->except(['show']);
        Route::post('/units/{unit}/images/{image}/primary', [ManagerUnitController::class, 'setPrimaryImage'])->name('units.images.primary');
        Route::delete('/units/{unit}/images/{image}', [ManagerUnitController::class, 'destroyImage'])->name('units.images.destroy');

        // Unit date availability blocks
        Route::get('/units/{unit}/availability', [ManagerAvailabilityController::class, 'index'])->name('units.availability.index');
        Route::post('/units/{unit}/availability', [ManagerAvailabilityController::class, 'store'])->name('units.availability.store');
        Route::delete('/units/{unit}/availability/{block}', [ManagerAvailabilityController::class, 'destroy'])->name('units.availability.destroy');

        // Payment methods & QR codes
        Route::resource('payment-methods', ManagerPaymentMethodController::class)->except(['show']);
        Route::patch('/payment-methods/{paymentMethod}/toggle', [ManagerPaymentMethodController::class, 'toggleStatus'])->name('payment-methods.toggle');

        // Bookings management
        Route::get('/bookings', [ManagerBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [ManagerBookingController::class, 'show'])->name('bookings.show');
        Route::get('/bookings/{booking}/renter-id', [ManagerBookingController::class, 'downloadRenterId'])->name('bookings.renter-id');
        Route::patch('/bookings/{booking}/renter-id/verify', [ManagerBookingController::class, 'verifyRenterId'])->name('bookings.renter-id.verify');
        Route::post('/bookings/{booking}/approve', [ManagerBookingController::class, 'approve'])->name('bookings.approve');
        Route::post('/bookings/{booking}/reject', [ManagerBookingController::class, 'reject'])->name('bookings.reject');

        // Close a finished stay & settle the security deposit
        Route::post('/bookings/{booking}/complete', [ManagerBookingController::class, 'complete'])->name('bookings.complete');

        // Manager <-> Renter conversation for a reservation
        Route::get('/bookings/{booking}/messages', [ManagerChatController::class, 'index'])->name('bookings.messages');
        Route::post('/bookings/{booking}/messages', [ManagerChatController::class, 'store'])->name('bookings.messages.store');

        // Conversations inbox (list of renter chats + their status)
        Route::get('/chats', [ManagerChatController::class, 'list'])->name('chats.index');
        Route::get('/chats/{booking}', [ManagerChatController::class, 'conversation'])->name('chats.show');

        // Payment verifications
        Route::get('/payments', [ManagerPaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments/{payment}/verify', [ManagerPaymentController::class, 'verify'])->name('payments.verify');
    });
});

/*
|--------------------------------------------------------------------------
| Superadmin Portal Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('superadmin.')->middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/dashboard', [SuperadminDashboardController::class, 'index'])->name('dashboard');

    // Managers verification & management
    Route::get('/managers', [SuperadminManagerController::class, 'index'])->name('managers.index');
    Route::get('/managers/create', [SuperadminManagerController::class, 'create'])->name('managers.create');
    Route::post('/managers', [SuperadminManagerController::class, 'store'])->name('managers.store');
    Route::get('/managers/{manager}', [SuperadminManagerController::class, 'show'])->name('managers.show');
    Route::get('/managers/{manager}/credential', [SuperadminManagerController::class, 'downloadCredential'])->name('managers.credential');
    Route::patch('/managers/{manager}/verification', [SuperadminManagerController::class, 'updateVerification'])->name('managers.verification');
    Route::patch('/managers/{manager}/status', [SuperadminManagerController::class, 'updateStatus'])->name('managers.status');
    Route::patch('/managers/{manager}/unlock', [SuperadminManagerController::class, 'unlock'])->name('managers.unlock');

    // Property categories / unit types
    Route::get('/unit-types', [SuperadminUnitTypeController::class, 'index'])->name('unit-types.index');
    Route::post('/unit-types', [SuperadminUnitTypeController::class, 'store'])->name('unit-types.store');
    Route::put('/unit-types/{unitType}', [SuperadminUnitTypeController::class, 'update'])->name('unit-types.update');
    Route::patch('/unit-types/{unitType}/toggle', [SuperadminUnitTypeController::class, 'toggleActive'])->name('unit-types.toggle');
    Route::delete('/unit-types/{unitType}', [SuperadminUnitTypeController::class, 'destroy'])->name('unit-types.destroy');

    // Security audit trail (manager logins & unit changes)
    Route::get('/logs/security', [SuperadminSecurityLogController::class, 'index'])->name('logs.security');

    // Renter <-> manager transaction ledger
    Route::get('/logs/transactions', [SuperadminTransactionLogController::class, 'index'])->name('logs.transactions');

    // Direct support inbox (locked accounts + verified managers)
    Route::get('/support', [SuperadminSupportController::class, 'index'])->name('support.index');
    Route::get('/support/attachments/{message}', [SuperadminSupportController::class, 'downloadAttachment'])->name('support.attachment');
    Route::get('/support/{conversation}', [SuperadminSupportController::class, 'show'])->name('support.show');
    Route::get('/support/{conversation}/poll', [SuperadminSupportController::class, 'poll'])->middleware('throttle:120,1')->name('support.poll');
    Route::post('/support/{conversation}/messages', [SuperadminSupportController::class, 'store'])->middleware('throttle:30,1')->name('support.store');
    Route::patch('/support/{conversation}/close', [SuperadminSupportController::class, 'close'])->name('support.close');

    // Superadmin user settings & password management
    Route::get('/settings', [SuperadminSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SuperadminSettingsController::class, 'updateProfile'])->name('settings.update');
    Route::put('/settings/password', [SuperadminSettingsController::class, 'updatePassword'])->name('settings.password');
});
