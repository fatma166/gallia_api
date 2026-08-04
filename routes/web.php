<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{AuthController,DashboardController,SiteSettingsController,RequestsController,NewsController,PartnersController,InitiativesController,ServicesController,EventsController,SitePagesController,HomeStatisticsController,SubscriptionsController,EventRegistrationsController,NewsCategoriesController,MembershipPlansController,KnowledgeItemsController};

Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

Route::prefix('admin')->group(function () {
    Route::get('login', [AuthController::class, 'create'])->name('admin.login');
    Route::post('login', [AuthController::class, 'store'])->name('admin.login.store');
    Route::middleware(['auth', 'role:admin,editor,employee'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('logout', [AuthController::class, 'destroy'])->name('admin.logout');
        Route::get('settings', [SiteSettingsController::class, 'edit'])->name('admin.settings.edit');
        Route::put('settings', [SiteSettingsController::class, 'update'])->name('admin.settings.update');
        Route::resource('pages', SitePagesController::class)->except('show')->names('admin.pages');
        Route::resource('statistics', HomeStatisticsController::class)->except('show')->names('admin.statistics');
        Route::resource('membership-plans', MembershipPlansController::class)->except('show')->names('admin.membership-plans');
        Route::resource('knowledge', KnowledgeItemsController::class)->except('show')->names('admin.knowledge');
        Route::get('messages', [RequestsController::class, 'messages'])->name('admin.messages');
        Route::put('messages/{id}', [RequestsController::class, 'updateMessage'])->name('admin.messages.update');
        Route::delete('messages/{id}', [RequestsController::class, 'destroyMessage'])->name('admin.messages.destroy');
        Route::get('consultations', [RequestsController::class, 'consultations'])->name('admin.consultations');
        Route::resource('services', ServicesController::class)->except('show')->names('admin.services');
        Route::resource('news', NewsController::class)->except('show')->names('admin.news');
        Route::resource('news-categories', NewsCategoriesController::class)->except('show')->names('admin.news-categories');
        Route::resource('events', EventsController::class)->except('show')->names('admin.events');
        Route::get('event-registrations', [EventRegistrationsController::class, 'index'])->name('admin.event-registrations.index');
        Route::put('event-registrations/{id}', [EventRegistrationsController::class, 'update'])->name('admin.event-registrations.update');
        Route::delete('event-registrations/{id}', [EventRegistrationsController::class, 'destroy'])->name('admin.event-registrations.destroy');
        Route::resource('partners', PartnersController::class)->except('show')->names('admin.partners');
        Route::resource('initiatives', InitiativesController::class)->except('show')->names('admin.initiatives');
        Route::get('subscriptions', [SubscriptionsController::class, 'index'])->name('admin.subscriptions.index');
        Route::delete('subscriptions/{id}', [SubscriptionsController::class, 'destroy'])->name('admin.subscriptions.destroy');
    });
});

