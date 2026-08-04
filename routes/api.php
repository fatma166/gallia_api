<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\V1\{
    HomeController, ServicesController, NewsController, EventsController,
    InitiativesController, PartnersController, SubscriptionsController, SiteController, PagesController,
    HomeStatisticsController, EventRegistrationsController, NewsCategoriesController, KnowledgeItemsController
};

Route::get('home', [HomeController::class, 'index']);
Route::get('settings', [SiteController::class, 'settings']);
Route::get('home-statistics', [HomeStatisticsController::class, 'index']);
Route::get('pages', [PagesController::class, 'index']);
Route::get('pages/{slug}', [PagesController::class, 'show'])->where('slug', '.*');
Route::get('service-categories', [SiteController::class, 'serviceCategories']);
Route::get('service-categories/{slug}/details', [SiteController::class, 'serviceCategoryDetails']);
Route::get('membership-plans', [SiteController::class, 'membershipPlans']);
Route::get('statistics', [SiteController::class, 'statistics']);
Route::get('library-items', [SiteController::class, 'library']);
Route::get('organizations', [SiteController::class, 'organizations']);
Route::post('newsletter/subscribe', [SiteController::class, 'subscribe']);
Route::post('contact', [SiteController::class, 'contact']);
Route::post('legal-consultations', [SiteController::class, 'legalConsultation']);
Route::get('services', [ServicesController::class, 'index']);
Route::get('services/{id}', [ServicesController::class, 'show']);
Route::get('news-categories', [NewsCategoriesController::class, 'index']);
Route::get('news', [NewsController::class, 'index']);
Route::get('news/latest', [NewsController::class, 'latest']);
Route::get('news/most-read', [NewsController::class, 'mostRead']);
Route::get('news/{id}/related', [NewsController::class, 'related']);
Route::get('news/{id}', [NewsController::class, 'show']);
Route::get('events', [EventsController::class, 'index']);
Route::get('events/latest', [EventsController::class, 'latest']);
Route::get('events/{id}/details', [EventsController::class, 'details']);
Route::post('events/{id}/registrations', [EventRegistrationsController::class, 'store']);
Route::get('events/{id}', [EventsController::class, 'show']);
Route::get('initiatives', [InitiativesController::class, 'index']);
Route::get('initiatives/{id}', [InitiativesController::class, 'show']);
Route::get('knowledge', [KnowledgeItemsController::class, 'index']);
Route::get('knowledge/{id}', [KnowledgeItemsController::class, 'show']);
Route::get('partners', [PartnersController::class, 'index']);
Route::get('partners/{id}', [PartnersController::class, 'show']);

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
});

Route::middleware(['auth:sanctum', 'role:admin,editor,employee'])->group(function () {
    foreach ([
        'services' => ServicesController::class,
        'news' => NewsController::class,
        'events' => EventsController::class,
        'initiatives' => InitiativesController::class,
        'partners' => PartnersController::class,
        'subscriptions' => SubscriptionsController::class,
        'pages' => PagesController::class,
        'home-statistics' => HomeStatisticsController::class,
        'knowledge' => KnowledgeItemsController::class,
    ] as $uri => $controller) {
        Route::post($uri, [$controller, 'store']);
        Route::put($uri.'/{id}', [$controller, 'update']);
        Route::patch($uri.'/{id}', [$controller, 'update']);
        Route::delete($uri.'/{id}', [$controller, 'destroy']);
    }
});

