<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;
use App\Http\Controllers\Api\GameApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
	Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
	Route::post('/login', [AuthController::class, 'login'])->name('login.store');
	Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
	Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
	Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

	Route::get('/games', [GameController::class, 'index'])->name('games.index');
	Route::get('/games/{gameType}', [GameController::class, 'show'])->name('games.show');

	Route::get('/leaderboards', [LeaderboardController::class, 'index'])->name('leaderboards.index');
	Route::get('/leaderboards/{gameType}', [LeaderboardController::class, 'show'])->name('leaderboards.show');

	Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
	Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

	Route::prefix('api')->name('api.')->group(function () {
		Route::post('/games/{gameType}/move', [GameApiController::class, 'move'])->name('games.move');
		Route::post('/games/{gameType}/reset', [GameApiController::class, 'reset'])->name('games.reset');
	});
});

$adminPrefix = trim(config('game.admin_prefix'), '/').'/admin';

Route::prefix($adminPrefix)->group(function () {
	Route::middleware('guest')->group(function () {
		Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
		Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.store');
	});

	Route::middleware('auth')->group(function () {
		Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
		Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
		Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('plans.index');
		Route::post('/subscriptions/{plan}', [SubscriptionController::class, 'store'])->name('plans.subscribe');
		Route::get('/withdrawals', [WithdrawalController::class, 'index'])->middleware('subscription.active')->name('withdrawals.index');
		Route::post('/withdrawals', [WithdrawalController::class, 'store'])->middleware('subscription.active')->name('withdrawals.store');
	});

	Route::middleware(['auth', 'admin'])->group(function () {
		Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
		Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');

		Route::get('/manage/plans', [AdminPlanController::class, 'index'])->name('admin.plans.index');
		Route::post('/manage/plans', [AdminPlanController::class, 'store'])->name('admin.plans.store');
		Route::put('/manage/plans/{plan}', [AdminPlanController::class, 'update'])->name('admin.plans.update');

		Route::get('/manage/subscriptions', [AdminSubscriptionController::class, 'index'])->name('admin.subscriptions.index');
		Route::put('/manage/subscriptions/{subscription}', [AdminSubscriptionController::class, 'update'])->name('admin.subscriptions.update');

		Route::get('/settings', [AdminSettingController::class, 'edit'])->name('admin.settings.edit');
		Route::put('/settings', [AdminSettingController::class, 'update'])->name('admin.settings.update');

		Route::get('/manage/withdrawals', [AdminWithdrawalController::class, 'index'])->name('admin.withdrawals.index');
		Route::put('/manage/withdrawals/{withdrawal}', [AdminWithdrawalController::class, 'update'])->name('admin.withdrawals.update');

		Route::get('/reports/earnings', [AdminReportController::class, 'earnings'])->name('admin.reports.earnings');
		Route::get('/reports/leaderboards', [AdminReportController::class, 'leaderboards'])->name('admin.reports.leaderboards');
	});
});
