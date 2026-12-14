<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\HospitalDirectoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RequestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Smart Blood Donor & Emergency Management System
|--------------------------------------------------------------------------
| Public pages are open to everyone; the workflow lives behind auth.
|--------------------------------------------------------------------------
*/

// ---------------------------------------------------------------- public
Route::get('/', [PageController::class, 'landing'])->name('home');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how');
Route::get('/hospitals', [HospitalDirectoryController::class, 'index'])->name('hospitals.index');
Route::get('/hospitals/{id}', [HospitalDirectoryController::class, 'show'])->whereNumber('id')->name('hospitals.show');

// Certificate verification is public on purpose: anyone can check a certificate.
Route::get('/verify', [PageController::class, 'verifyForm'])->name('verify.form');
Route::post('/verify', [PageController::class, 'verifyLookup'])->name('verify.lookup');
Route::get('/verify/{code}', [PageController::class, 'verifyShow'])->name('verify.show');

// ------------------------------------------------------------------ auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ------------------------------------------------------------ signed in
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/network-map', [HospitalDirectoryController::class, 'map'])->name('map');

    // Donors
    Route::get('/donors', [DonorController::class, 'index'])->name('donors.index');
    Route::get('/donors/search', [DonorController::class, 'search'])->name('donors.search');
    Route::get('/donors/create', [DonorController::class, 'create'])->name('donors.create');
    Route::post('/donors', [DonorController::class, 'store'])->name('donors.store');
    Route::get('/donors/map', [DonorController::class, 'mapView'])->name('donors.map');
    Route::get('/donors/{id}', [DonorController::class, 'show'])->whereNumber('id')->name('donors.show');
    Route::put('/donors/{id}', [DonorController::class, 'update'])->whereNumber('id')->name('donors.update');
    Route::delete('/donors/{id}', [DonorController::class, 'destroy'])->whereNumber('id')->name('donors.destroy');
    Route::post('/donors/{id}/toggle-availability', [DonorController::class, 'toggleAvailability'])->whereNumber('id')->name('donors.toggle');
    Route::get('/my-donations', [DonorController::class, 'myDonations'])->name('donors.mydonations');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    // Blood requests — fixed paths BEFORE the {id} wildcard
    Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/opportunities', [RequestController::class, 'opportunities'])->name('requests.opportunities');
    Route::get('/my-requests', [RequestController::class, 'myRequests'])->name('requests.mine');
    Route::get('/requests/create', [RequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/{id}', [RequestController::class, 'show'])->whereNumber('id')->name('requests.show');
    Route::get('/requests/{id}/certificate', [RequestController::class, 'certificate'])->whereNumber('id')->name('requests.certificate');

    // Donor actions
    Route::post('/requests/{id}/claim', [RequestController::class, 'claim'])->whereNumber('id')->name('requests.claim');
    Route::post('/requests/{id}/decline', [RequestController::class, 'decline'])->whereNumber('id')->name('requests.decline');

    // Confirmations & messaging
    Route::post('/requests/{id}/confirm-donor', [RequestController::class, 'confirmDonor'])->whereNumber('id')->name('requests.confirmDonor');
    Route::post('/requests/{id}/confirm-recipient', [RequestController::class, 'confirmRecipient'])->whereNumber('id')->name('requests.confirmRecipient');
    Route::post('/requests/{id}/message', [RequestController::class, 'message'])->whereNumber('id')->name('requests.message');
    Route::post('/requests/{id}/cancel', [RequestController::class, 'cancel'])->whereNumber('id')->name('requests.cancel');
    Route::post('/requests/{id}/verify', [RequestController::class, 'verify'])->whereNumber('id')->name('requests.verify');

    // Admin decisions on a request
    Route::post('/requests/{id}/approve', [RequestController::class, 'approve'])->whereNumber('id')->name('requests.approve');
    Route::post('/requests/{id}/reject', [RequestController::class, 'reject'])->whereNumber('id')->name('requests.reject');
    Route::post('/requests/{id}/complete', [RequestController::class, 'complete'])->whereNumber('id')->name('requests.complete');
    Route::delete('/requests/{id}', [RequestController::class, 'destroy'])->whereNumber('id')->name('requests.destroy');

    // Hospital portal
    Route::middleware('hospital')->prefix('hospital')->name('hospital.')->group(function () {
        Route::get('/', [HospitalController::class, 'dashboard'])->name('dashboard');
        Route::get('/requests', [HospitalController::class, 'requests'])->name('requests');
        Route::post('/verify', [HospitalController::class, 'verify'])->name('verify');
    });
});

// ----------------------------------------------------------------- admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/donors', [AdminController::class, 'donors'])->name('admin.donors');
    Route::get('/admin/requests', [AdminController::class, 'requests'])->name('admin.requests');
    Route::get('/admin/stats', [AdminController::class, 'stats'])->name('admin.stats');
    Route::delete('/admin/donors/{id}', [AdminController::class, 'destroyDonor'])->name('admin.donor.delete');
    Route::delete('/admin/requests/{id}', [AdminController::class, 'destroyRequest'])->name('admin.request.delete');
    Route::post('/admin/broadcast', [AdminController::class, 'broadcastAlert'])->name('admin.broadcast');
    Route::get('/admin/stocks', [AdminController::class, 'stocks'])->name('admin.stocks');
    Route::post('/admin/stocks/{id}', [AdminController::class, 'updateStock'])->name('admin.stock.update');
    Route::get('/admin/export/donors', [AdminController::class, 'exportDonors'])->name('admin.export.donors');
    Route::get('/admin/export/requests', [AdminController::class, 'exportRequests'])->name('admin.export.requests');

    // Hospital network management
    Route::get('/admin/hospitals', [AdminController::class, 'hospitals'])->name('admin.hospitals');
    Route::post('/admin/hospitals', [AdminController::class, 'storeHospital'])->name('admin.hospitals.store');
    Route::post('/admin/hospitals/{id}/toggle', [AdminController::class, 'toggleHospital'])->name('admin.hospitals.toggle');
});
