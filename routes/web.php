<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\AnalyticsController as AdminAnalyticsController;
use App\Http\Controllers\Admin\CooperationInquiryController as AdminCooperationInquiryController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\PublicationController as AdminPublicationController;
use App\Http\Controllers\Admin\OrganizationPageController as AdminOrganizationPageController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/bs');

Route::get('/sitemap.xml', \App\Http\Controllers\SitemapController::class)->name('sitemap');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
    Route::post('/register', [AdminAuthController::class, 'register'])
        ->middleware('throttle:3,10')
        ->name('register');
    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])
        ->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])
        ->middleware('throttle:3,10')
        ->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'show'])->name('account.show');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])
        ->middleware('throttle:6,1')
        ->name('account.password.update');
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::redirect('/', '/admin/news')->name('home');
        Route::get('/academy', [\App\Http\Controllers\Admin\AcademyPageController::class, 'index'])->name('academy.index');
        Route::get('/academy/{page}/edit', [\App\Http\Controllers\Admin\AcademyPageController::class, 'edit'])->name('academy.edit');
        Route::put('/academy/{page}', [\App\Http\Controllers\Admin\AcademyPageController::class, 'update'])->name('academy.update');
        Route::get('/organization', [AdminOrganizationPageController::class, 'index'])->name('organization.index');
        Route::get('/organization/{topic}/{item?}', [AdminOrganizationPageController::class, 'edit'])->name('organization.edit');
        Route::put('/organization/{topic}/{item?}', [AdminOrganizationPageController::class, 'update'])->name('organization.update');
        Route::resource('projects', AdminProjectController::class)->except('show');
        Route::resource('news', AdminNewsController::class)
            ->parameters(['news' => 'newsPost'])
            ->except('show');
        Route::resource('members', AdminMemberController::class)->except('show');
        Route::resource('publications', AdminPublicationController::class)->except('show');
        Route::resource('cooperation-inquiries', AdminCooperationInquiryController::class)
            ->parameters(['cooperation-inquiries' => 'cooperationInquiry'])
            ->only(['index', 'show']);
        Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics.index');

        Route::middleware('super_admin')->group(function () {
            Route::post('/news/secondary-images/setup', [AdminNewsController::class, 'setupSecondaryImages'])
                ->name('news.secondary-images.setup');
            Route::post('/members/setup', [AdminMemberController::class, 'setup'])
                ->name('members.setup');
            Route::post('/publications/setup', [AdminPublicationController::class, 'setup'])
                ->name('publications.setup');
            Route::post('/projects/setup', [AdminProjectController::class, 'setup'])
                ->name('projects.setup');
            Route::post('/cooperation-inquiries/setup', [AdminCooperationInquiryController::class, 'setup'])
                ->name('cooperation-inquiries.setup');
            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::patch('/users/{user}/role', [AdminUserController::class, 'update'])->name('users.update');
        });
    });
});

Route::prefix('{locale}')
    ->where(['locale' => 'bs|en'])
    ->middleware('locale')
    ->group(function () {
        require __DIR__.'/site.php';
    });
