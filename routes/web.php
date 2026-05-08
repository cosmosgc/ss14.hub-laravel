<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ServerHubAdminController;
use App\Http\Controllers\Admin\OAuthClientController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '';
});

Route::get('/dashboard', function () {
    $servers = \App\Models\AdvertisedServer::where('expires', '>', now())->get();
    $user = auth()->user();
    return view('dashboard', compact('servers', 'user'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User OAuth Apps (Developer Settings)
    Route::get('/developer', [DeveloperController::class, '__invoke'])->name('developer.index');
    Route::get('/developer/create', [DeveloperController::class, 'create'])->name('developer.create');
    Route::post('/developer', [DeveloperController::class, 'store'])->name('developer.store');
    Route::delete('/developer/{id}', [DeveloperController::class, 'destroy'])->name('developer.destroy');
});

// Admin Panel Routes
Route::middleware(['auth', 'admin:SysAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserManagementController::class);
    Route::post('users/{user}/lock', [UserManagementController::class, 'lock'])->name('users.lock');
    Route::post('users/{user}/unlock', [UserManagementController::class, 'unlock'])->name('users.unlock');
    Route::post('users/{user}/clear-2fa', [UserManagementController::class, 'clear2FA'])->name('users.clear2FA');

    Route::resource('servers', ServerHubAdminController::class);
    Route::get('communities', [ServerHubAdminController::class, 'communities'])->name('communities');
    Route::get('communities/create', [ServerHubAdminController::class, 'createCommunity'])->name('communities.create');
    Route::post('communities', [ServerHubAdminController::class, 'storeCommunity'])->name('communities.store');
    Route::get('communities/{community}/edit', [ServerHubAdminController::class, 'editCommunity'])->name('communities.edit');
    Route::patch('communities/{community}', [ServerHubAdminController::class, 'updateCommunity'])->name('communities.update');
    Route::delete('communities/{community}', [ServerHubAdminController::class, 'destroyCommunity'])->name('communities.destroy');
    Route::post('communities/{community}/add-address', [ServerHubAdminController::class, 'addAddress'])->name('communities.addAddress');
    Route::delete('communities/{community}/remove-address/{address}', [ServerHubAdminController::class, 'removeAddress'])->name('communities.removeAddress');
    Route::post('communities/{community}/add-domain', [ServerHubAdminController::class, 'addDomain'])->name('communities.addDomain');
    Route::delete('communities/{community}/remove-domain/{domain}', [ServerHubAdminController::class, 'removeDomain'])->name('communities.removeDomain');
    Route::post('communities/{community}/add-info-match', [ServerHubAdminController::class, 'addInfoMatch'])->name('communities.addInfoMatch');
    Route::delete('communities/{community}/remove-info-match/{match}', [ServerHubAdminController::class, 'removeInfoMatch'])->name('communities.removeInfoMatch');

    // OAuth Client Management (SysAdmin only)
    Route::get('clients', [OAuthClientController::class, 'index'])->name('clients.index');
    Route::delete('clients/{id}', [OAuthClientController::class, 'destroy'])->name('clients.destroy');

    // Audit Logs
    Route::get('audit-logs', [DashboardController::class, 'auditLogs'])->name('audit-logs.index');
});

require __DIR__.'/auth.php';
