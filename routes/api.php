<?php

use App\Http\Controllers\ApprovedCalendarEventController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\CalendarEventController;
use App\Http\Controllers\CheckSurveyCompletionController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\ERPCustomerController;
use App\Http\Controllers\ERPProductController;
use App\Http\Controllers\ERPProjectController;
use App\Http\Controllers\FileChunkController;
use App\Http\Controllers\FileFeedController;
use App\Http\Controllers\GlossaryController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OneDriveSearchController;
use App\Http\Controllers\OneDriveSyncController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ParseFormsUrlController;
use App\Http\Controllers\ProcessedOrderController;
use App\Http\Controllers\SearchHistoryController;
use App\Http\Controllers\SearchSuggestionsController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\SurveyResponseController;
use App\Http\Controllers\SurveyWebhookController;
use App\Http\Controllers\TemporaryMediaController;
use App\Http\Controllers\TemporaryMediaDraftController;
use App\Http\Controllers\TimezoneController;
use App\Http\Controllers\TradeShowRequestMaterialController;
use App\Http\Controllers\UserActivityController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(['middleware' => ['auth:sanctum', 'password.check']], function () {
    Route::post('temporary-media', TemporaryMediaController::class)
        ->name('temporary-media.store');
    Route::get('temporary-media/draftId', TemporaryMediaDraftController::class)
        ->name('temporary-media-drafts.store');
    Route::get('/conversations', [ConversationController::class, 'index'])->name('conversations.index');
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::post('/conversations', [ConversationController::class, 'store'])->name('conversations.store');

    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])->name('conversationMessages.store');
    Route::put('/conversations/{conversation}/messages/{message}', [MessageController::class, 'update'])->name('conversationMessages.update');
    Route::get('/conversations/{conversation}/messages/{message}', [MessageController::class, 'show'])->name('conversationMessages.show');

    // Locale
    Route::get('/locales', LocaleController::class)->name('locales.index');

    // Timezones
    Route::get('/timezones', [TimezoneController::class, 'index'])->name('timezones.index');

    // Orders
    Route::get('/orders', [ProcessedOrderController::class, 'index'])
        ->name('processed-orders.index');
    Route::delete('/processed-orders/{order}', [ProcessedOrderController::class, 'destroy'])
        ->name('processed-orders.destroy');
    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    // Groups
    Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
    // Boards
    Route::get('/boards', [BoardController::class, 'index'])->name('boards.index');
    // Organizations
    Route::get('/organizations', [OrganizationController::class, 'index'])->name('organizations.index');
    Route::delete('/organizations/{organization}', [OrganizationController::class, 'destroy'])
        ->name('organizations.destroy');

    // Trade Show Request Materials
    Route::get('/trade-show-request-materials', [TradeShowRequestMaterialController::class, 'index'])
        ->name('trade-show-request-materials.index');

    // OneDrive Syncs
    Route::get('/onedrive-syncs', [OneDriveSyncController::class, 'index'])
        ->name('onedrive-syncs.index');
    Route::post('/onedrive-syncs', [OneDriveSyncController::class, 'store'])
        ->name('onedrive-syncs.store');
    Route::delete('/onedrive-syncs/{oneDriveSync}', [OneDriveSyncController::class, 'destroy'])
        ->name('onedrive-syncs.destroy');

    Route::get('/onedrive-search', OneDriveSearchController::class)
        ->name('onedrive.search');

    // Data Storage Search
    Route::get('/data-storage-search/suggestions', SearchSuggestionsController::class)->name('search.suggestions');

    // Search History
    Route::get('/data-storage-search/history', [SearchHistoryController::class, 'index'])->name('search.history');
    Route::post('/data-storage-search/history', [SearchHistoryController::class, 'store'])->name('search.history.store');

    // ERP Data
    Route::group([
        'prefix' => 'erp',
        'middleware' => 'can:view erp data',
    ], function () {
        // Customers
        Route::get('/customers', ERPCustomerController::class)
            ->name('erp.customers.index');

        // Products
        Route::get('/erp-products', ERPProductController::class)
            ->name('erp.products.index');

        // Projects
        Route::get('/projects', ERPProjectController::class)
            ->name('erp.projects.index');
    });

    // Events
    Route::get('/calendars/{calendar}/events', [CalendarEventController::class, 'index'])
        ->name('calendars.events.index');
    Route::post('/calendars/{calendar}/events', [CalendarEventController::class, 'store'])
        ->name('calendars.events.store');
    Route::put('/calendars/{calendar}/events/{event}', [CalendarEventController::class, 'update'])
        ->name('calendars.events.update');
    Route::delete('/calendars/{calendar}/events/{event}', [CalendarEventController::class, 'destroy'])
        ->name('calendars.events.destroy');
    Route::post('/calendars/{calendar}/events/{event}/approve', ApprovedCalendarEventController::class)
        ->name('calendars.events.approve');

    // Glossaries
    Route::get('/glossaries', [GlossaryController::class, 'index'])->name('glossaries.index');
    Route::get('/glossaries/{glossary}', [GlossaryController::class, 'show'])->name('glossaries.show');

    // File Chunks
    Route::post('/file-chunks', [FileChunkController::class, 'store'])
        ->name('file-chunks.store')
        ->block(lockSeconds: 2, waitSeconds: 2);
    Route::patch('/file-chunks/{folder?}', [FileChunkController::class, 'update'])
        ->name('file-chunks.update');

    // File Feed
    Route::get('/files/feed', FileFeedController::class)
        ->name('files.feed');

    Route::post('/users/activity', UserActivityController::class)
        ->name('users.activity');

    // Survey URL Parser - extract form URL and token question ID from pre-filled URL
    Route::post('/surveys/parse-forms-url', ParseFormsUrlController::class)
        ->name('surveys.parse-forms-url');

    // Surveys - User responses (before apiResource to avoid route conflicts)
    Route::get('/surveys/active', [SurveyResponseController::class, 'active'])
        ->name('surveys.active');
    Route::post('/surveys/{survey}/respond', [SurveyResponseController::class, 'respond'])
        ->name('surveys.respond');
    Route::get('/surveys/{survey}/check-completion', CheckSurveyCompletionController::class)
        ->name('surveys.check-completion');

    // Surveys - Admin CRUD
    Route::post('/surveys/{survey}/duplicate', [SurveyController::class, 'duplicate'])
        ->name('surveys.duplicate');
    Route::apiResource('surveys', SurveyController::class);
});

// Survey Webhook (no auth - uses token validation)
Route::post('/webhooks/surveys/completed', [SurveyWebhookController::class, 'completed'])
    ->name('surveys.webhook.completed');
