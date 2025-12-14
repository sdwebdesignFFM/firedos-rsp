<?php

use App\Http\Controllers\AdminCenterController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\BulkFileDownloadController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CalendarEventController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentLikeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExternalUserFileController;
use App\Http\Controllers\ExternalUserFileDownloadController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\FileShareController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\FolderShareController;
use App\Http\Controllers\FollowerThreadController;
use App\Http\Controllers\ForumCategoryController;
use App\Http\Controllers\ForumPostController;
use App\Http\Controllers\ForumPostLikeController;
use App\Http\Controllers\ForumThreadController;
use App\Http\Controllers\ForumThreadSolutionController;
use App\Http\Controllers\GdprController;
use App\Http\Controllers\GlossaryController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\NewsArchiveController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\OrderOfferController;
use App\Http\Controllers\OrderSummaryController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PinnedStickyNoteController;
use App\Http\Controllers\ProcessedOrderController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublishedForumThreadController;
use App\Http\Controllers\PublishedStickyNoteController;
use App\Http\Controllers\RequestDeleteRightsController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ShippedOrderController;
use App\Http\Controllers\StickyNoteCommentController;
use App\Http\Controllers\StickyNoteController;
use App\Http\Controllers\StickyNoteLikeController;
use App\Http\Controllers\TradeShowRequestController;
use App\Http\Controllers\TradeShowRequestMaterialController;
use App\Http\Controllers\UserAvatarController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserSettingController;
use App\Http\Controllers\WeekTestController as CalendarViewController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'password.check', 'gdpr.check'])->group(function () {
    Route::redirect('/', '/dashboard');
    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    // Route::get('/dashboard', function () {
    //     return to_route('boards.show', ['board' => 1]);
    // })->name('dashboard');

    // GDPR Acceptance
    Route::get('/gdpr', [GdprController::class, 'index'])->name('gdpr.index');
    Route::post('/gdpr', [GdprController::class, 'store'])->name('gdpr.store');

    // Boards
    Route::get('/boards/{board}', [BoardController::class, 'show'])->name('boards.show');
    Route::get('/boards/{board}/news-archive', NewsArchiveController::class)->name('boards.news-archive');

    // Sticky Notes
    Route::get('/boards/{board}/sticky-notes', [StickyNoteController::class, 'index'])
        ->name('sticky-notes.index');
    Route::post('/boards/{board}/sticky-notes', [StickyNoteController::class, 'store'])
        ->name('sticky-notes.store');
    Route::get('/sticky-notes/{stickyNote}', [StickyNoteController::class, 'show'])
        ->name('sticky-notes.show');
    Route::put('/sticky-notes/{stickyNote}', [StickyNoteController::class, 'update'])
        ->name('sticky-notes.update');
    Route::delete('/sticky-notes/{stickyNote}', [StickyNoteController::class, 'destroy'])
        ->name('sticky-notes.destroy');
    Route::post('/sticky-notes/{stickyNote}/likes', StickyNoteLikeController::class, 'store')
        ->name('sticky-notes.likes.store');

    Route::patch('/sticky-notes/{stickyNote}/publish', PublishedStickyNoteController::class)
        ->name('sticky-notes.publish');

    // Pinned Sticky Notes
    Route::post('/sticky-notes/{stickyNote}/pin', [PinnedStickyNoteController::class, 'store'])
        ->name('pinned-sticky-notes.store');
    Route::delete('/sticky-notes/{stickyNote}/unpin', [PinnedStickyNoteController::class, 'destroy'])
        ->name('pinned-sticky-notes.destroy');

    // Sticky Notes Comments
    Route::post('/sticky-notes/{stickyNote}/comments', [StickyNoteCommentController::class, 'store'])
        ->name('sticky-notes.comments.store');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/profile/{user}/avatar', [UserAvatarController::class, 'store'])
        ->name('user.avatar.store');
    Route::delete('/profile/{user}/avatar', [UserAvatarController::class, 'destroy'])
        ->name('user.avatar.destroy');

    // Forum
    Route::get('/forum', [ForumThreadController::class, 'index'])
        ->name('threads.index');
    Route::post('/forum', [ForumThreadController::class, 'store'])
        ->name('threads.store');
    Route::get('/forum/{forumThread}', [ForumThreadController::class, 'show'])
        ->name('threads.show');
    Route::put('/forum/{forumThread}', [ForumThreadController::class, 'update'])
        ->name('threads.update');
    Route::delete('/forum/{forumThread}', [ForumThreadController::class, 'destroy'])
        ->name('threads.destroy');

    Route::patch('/forum/{forumThread}/publish', PublishedForumThreadController::class)
        ->name('threads.publish');

    Route::post('/forum/{forumThread}/solution', ForumThreadSolutionController::class)
        ->name('threads.solution.store');

    // Forum Thread Followers
    Route::post('/forum/{forumThread}/follow', [FollowerThreadController::class, 'store'])
        ->name('threads.follow.store');
    Route::delete('/forum/{forumThread}/unfollow', [FollowerThreadController::class, 'destroy'])
        ->name('threads.follow.destroy');

    // Forum Category
    Route::get('/forum/categories/{forumCategory:slug}', [ForumCategoryController::class, 'show'])
        ->name('forum-categories.show');
    Route::post('forum-categories', [ForumCategoryController::class, 'store'])
        ->name('forum-categories.store');
    Route::delete('forum-categories/{forumCategory}', [ForumCategoryController::class, 'destroy'])
        ->name('forum-categories.destroy');

    // Forum Posts
    Route::post('/forum/{forumThread}/posts', [ForumPostController::class, 'store'])
        ->name('posts.store');
    Route::patch('/forum/{forumThread}/posts/{forumPost}', [ForumPostController::class, 'update'])
        ->name('posts.update');
    Route::delete('/forum/{forumThread}/posts/{forumPost}', [ForumPostController::class, 'destroy'])
        ->name('posts.destroy');
    Route::post('/posts/{forumPost}/likes', ForumPostLikeController::class)
        ->name('posts.likes.store');

    // Comments
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])
        ->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');
    Route::post('/comments/{comment}/likes', CommentLikeController::class)
        ->name('comments.likes.store');

    // Likes
    Route::delete('/likes/{like}', LikeController::class)
        ->name('likes.destroy');

    // Data Storage
    // Search
    Route::get('/data-storage-search', [SearchController::class, 'index'])->name('search.index');

    // Folders
    Route::get('/data-storage', [FolderController::class, 'index'])
        ->name('folders.index');
    Route::post('/data-storage', [FolderController::class, 'store'])
        ->name('folders.store')
        ->middleware([HandlePrecognitiveRequests::class]);
    Route::get('/data-storage/{folder}', [FolderController::class, 'show'])
        ->name('folders.show')->where('virtualFolderPath', '.*');
    Route::put('/data-storage/{folder}', [FolderController::class, 'update'])
        ->name('folders.update')
        ->middleware([HandlePrecognitiveRequests::class]);
    Route::delete('/data-storage/{folder}', [FolderController::class, 'destroy'])
        ->name('folders.destroy');
    Route::post('/data-storage/{folder}/request-delete-rights', RequestDeleteRightsController::class)
        ->name('folders.request-delete-rights');

    // Files
    Route::get('/files/{file}/download', FileDownloadController::class)
        ->name('files.download');
    Route::get('/files/bulk-download', BulkFileDownloadController::class)
        ->name('files.bulk-download');
    Route::put('/files/{file}', [FileController::class, 'update'])
        ->name('files.update');
    Route::delete('/files/{file}', [FileController::class, 'destroy'])
        ->name('files.destroy');

    // Shares
    // Create or Update Shares
    Route::post('/folders/{folder}/shares', FolderShareController::class)
        ->name('folders.shares.upsert');
    Route::post('/files/{file}/shares', FileShareController::class)
        ->name('files.shares.upsert');

    // User Search
    Route::get('/users/search', [UserController::class, 'index'])
        ->name('users.search.index');

    // Users
    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])
        ->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy');

    Route::post('/users/{user}/reset-password', ResetPasswordController::class)
        ->name('users.reset-password');

    // Groups
    Route::post('/groups', [GroupController::class, 'store'])
        ->name('groups.store');
    Route::put('/groups/{group}', [GroupController::class, 'update'])
        ->name('groups.update');
    Route::delete('/groups/{group}', [GroupController::class, 'destroy'])
        ->name('groups.destroy');

    // User Settings
    Route::post('/user-settings', [UserSettingController::class, 'store'])
        ->name('user-settings.store');
    // Calendar
    Route::get('/calendar', [CalendarController::class, 'index'])
        ->name('calendars.index');
    Route::get('/calendar/{calendar}', [CalendarController::class, 'show'])
        ->name('calendars.show');
    Route::patch('/calendar/{calendar}', [CalendarController::class, 'update'])
        ->name('calendars.update');
    Route::get('/calendar/{calendar}/{viewType}', CalendarViewController::class)
        ->name('calendars.view.index');
    Route::get('/calendar/{calendar}/events/{event}', [CalendarEventController::class, 'show'])
        ->name('calendars.events.show');

    // Admin Center
    Route::get('/admin-center', AdminCenterController::class)
        ->name('admin-center.index');

    // Marketing WebShop
    Route::resource('products', ProductController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);

    // Product Categories
    Route::post('product-categories', [ProductCategoryController::class, 'store'])
        ->name('product-categories.store');
    Route::put('product-categories/{productCategory}', [ProductCategoryController::class, 'update'])
        ->name('product-categories.update');
    Route::delete('product-categories/{productCategory}', [ProductCategoryController::class, 'destroy'])
        ->name('product-categories.destroy');

    // Order Items (Assign Products to OrdersItem/Order)
    Route::post('/order-items', [OrderItemController::class, 'store'])
        ->name('order-items.store');
    Route::put('/order-items/{orderItem}', [OrderItemController::class, 'update'])
        ->name('order-items.update');
    Route::delete('/order-items/{orderItem}', [OrderItemController::class, 'destroy'])
        ->name('order-items.destroy');

    // Order Summary
    Route::get('/order-summary', OrderSummaryController::class)
        ->name('order-summary.index');

    // Order Creation
    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    // Order Offers
    Route::post('/orders/{order}/create-offer', [OrderOfferController::class, 'store'])
        ->name('orders.create-offer');
    Route::patch('/orders/{order}/accept', [OrderOfferController::class, 'accept'])
        ->name('orders.accept');
    Route::delete('/orders/{order}/decline', [OrderOfferController::class, 'decline'])
        ->name('orders.decline');

    Route::post('/orders/{order}/process', [ProcessedOrderController::class, 'store'])
        ->name('orders.process');

    Route::post('/orders/{order}/ship', ShippedOrderController::class)
        ->name('orders.ship');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    // Billing
    Route::get('/billing', BillingController::class)
        ->name('billing.index');

    // Organizations
    Route::post('/organizations', [OrganizationController::class, 'store'])
        ->name('organizations.store');

    // Glossaries
    Route::post('/glossaries', [GlossaryController::class, 'store'])->name('glossaries.store');
    Route::put('/glossaries/{glossary}', [GlossaryController::class, 'update'])->name('glossaries.update');
    Route::delete('/glossaries/{glossary}', [GlossaryController::class, 'destroy'])->name('glossaries.destroy');

    // TradeShowRequest
    Route::get('/trade-show-request', [TradeShowRequestController::class, 'create'])
        ->name('trade-show-request.create');
    Route::post('/trade-show-request', [TradeShowRequestController::class, 'store'])
        ->middleware(HandlePrecognitiveRequests::class)
        ->name('trade-show-request.store');

    // Trade Show Request Materials
    Route::resource('trade-show-request-materials', TradeShowRequestMaterialController::class)
        ->only(['store', 'update', 'destroy']);
});

// Signed Routes
Route::middleware(['signed'])->group(function () {
    // Invitation Acceptance / Decline
    Route::get('invitations/{invitation}', [InvitationController::class, 'show'])
        ->name('invitations.show');
    Route::patch('invitations/{invitation}', [InvitationController::class, 'update'])
        ->name('invitations.update');

    Route::get('/external-users/{externalUser}/files', ExternalUserFileController::class)
        ->name('external-users.files.index');
    Route::get('/external-users/{externalUser}/files/{file}/download', ExternalUserFileDownloadController::class)
        ->name('external-users.files.download');
});

require __DIR__.'/auth.php';
