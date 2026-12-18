<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ThreadController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HirePositionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProjectInvitationController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\SteamImportController;
use Illuminate\Support\Facades\Storage;

Route::get('/profile', function () {
    return app(\App\Http\Controllers\ProfileController::class)->view(Auth::id());
})->middleware('auth')->name('profile');

Route::get('/profile/{id}', [ProfileController::class, 'view'])
    ->where('id', '[0-9]+')
    ->name('profile.view');

Route::middleware('auth')->prefix('profile')->group(function () {
    Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('auth/github', [SocialiteController::class, 'redirectToProvider'])->name('auth.github');

    Route::get('auth/github/callback', [SocialiteController::class, 'handleProviderCallback']);
});

Route::get('/profile/{id}/comments', [ProfileController::class, 'comments'])->name('profile.comments');

Route::middleware('role.guard:admin')->group(function () {
    Route::post('/profile/{id}/ban', [ProfileController::class, 'ban'])->name('profile.ban');
    Route::post('/profile/{id}/unban', [ProfileController::class, 'unban'])->name('profile.unban');
});

Route::get('/', [HomeController::class, 'index'])->name('index');

Route::get('/shop', [GameController::class, 'shop'])->name('shop');

Route::get('/game/{id}', [GameController::class, 'view'])
    ->where('id', '[0-9]+')
    ->name('game.view');

Route::middleware(['auth', 'logout.banned'])->prefix('reviews')->group(function () {
    Route::post('/games/{gameId}', [ReviewController::class, 'store'])->name('review.store');
    Route::put('/{reviewId}', [ReviewController::class, 'update'])->name('review.update');
    Route::delete('/{reviewId}', [ReviewController::class, 'delete'])->name('review.delete');
});

Route::middleware('role.guard:admin')->group(function () {
    Route::get('/games/{id}/remove', [GameController::class, 'confirmRemoval'])
        ->where('id', '[0-9]+')
        ->name('games.remove');

    Route::delete('/games/{id}/delete', [GameController::class, 'delete'])
        ->name('games.delete');

    Route::get('/games/publish', [GameController::class, 'create'])->name('games.create');

    Route::post('/peliculas/publish', [GameController::class, 'store'])->name('games.store');

    Route::get('/games/{id}/edit', [GameController::class, 'edit'])
        ->where('id', '[0-9]+')
        ->name('games.edit');

    Route::post('/games/{id}/update', [GameController::class, 'update'])
        ->where('id', '[0-9]+')
        ->name('games.update');

    Route::post('/games/{id}/tags/attach', [TagController::class, 'attach'])
        ->where('id', '[0-9]+')
        ->name('games.tags.attach');

    Route::delete('/games/{game_id}/tags/{tag_id}/detach', [TagController::class, 'detach'])
        ->where(['game_id' => '[0-9]+', 'tag_id' => '[0-9]+'])
        ->name('games.tags.detach');

    Route::post('/tags/store', [TagController::class, 'store'])->name('tags.store');
});

Route::middleware('role.guard:admin')->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'users'])->name('dashboard');

    Route::get('/users', [DashboardController::class, 'users'])->name('dashboard.users');
    Route::patch('/users/{id}/role', [DashboardController::class, 'updateRole'])->name('dashboard.users.updateRole');

    Route::get('/games', [GameController::class, 'dashboard'])->name('dashboard.games');

    Route::get('/comments', [CommentController::class, 'dashboard'])->name('dashboard.comments');

    Route::get('/posts', [BlogController::class, 'dashboard'])->name('dashboard.posts');
});

Route::middleware('role.guard:admin')->prefix('admin/dashboard')->name('dashboard.')->group(function () {
    Route::get('/ticket-requests', [DashboardController::class, 'ticketRequests'])
        ->name('ticket-requests');
    Route::post('/ticket-requests/{ticketRequest}/approve', [DashboardController::class, 'approveTicketRequest'])
        ->name('ticket-requests.approve');
    Route::post('/ticket-requests/{ticketRequest}/decline', [DashboardController::class, 'declineTicketRequest'])
        ->name('ticket-requests.decline');

    Route::get('/position-requests', [DashboardController::class, 'positionRequests'])
        ->name('position-requests');
    Route::post('/position-requests/{positionRequest}/approve', [DashboardController::class, 'approvePositionRequest'])
        ->name('position-requests.approve');
    Route::post('/position-requests/{positionRequest}/decline', [DashboardController::class, 'declinePositionRequest'])
        ->name('position-requests.decline');

    Route::get('/project-requests', [DashboardController::class, 'projectRequests'])
        ->name('project-requests');
    Route::post('/project-requests/{projectRequest}/approve', [DashboardController::class, 'approveProjectRequest'])
        ->name('project-requests.approve');
    Route::post('/project-requests/{projectRequest}/reject', [DashboardController::class, 'rejectProjectRequest'])
        ->name('project-requests.reject');

    Route::post('/project-requests/process-batch', [DashboardController::class, 'processBatchApprovals'])
        ->name('project-requests.process-batch');

    Route::get('/mechanics', [DashboardController::class, 'mechanics'])
        ->name('mechanics');
    Route::post('/mechanics/{mechanic_id}/approve', [MechanicController::class, 'approve'])
        ->name('mechanics.approve');
    Route::post('/mechanics/{mechanic_id}/reject', [MechanicController::class, 'reject'])
        ->name('mechanics.reject');

    Route::post('/mechanics/process-batch', [MechanicController::class, 'processBatchMechanicApprovals'])
        ->name('mechanics.process-batch');


    Route::get('/steam-import', [SteamImportController::class, 'showForm'])
        ->name('steam.import.form');
    Route::post('/steam-import', [SteamImportController::class, 'import'])
        ->name('steam.import');

});

Route::middleware(['auth'])->group(function () {
    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::post('/subscriptions/checkout', [SubscriptionController::class, 'checkout'])->name('subscriptions.checkout');
    Route::post('/subscriptions/cancel', [SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');

    // Return Callback URLs
    Route::get('/subscriptions/mercadopago/success', [SubscriptionController::class, 'success'])->name('subscriptions.mercadopago.success');
    Route::get('/subscriptions/mercadopago/failure', [SubscriptionController::class, 'failure'])->name('subscriptions.mercadopago.failure');
    Route::get('/subscriptions/mercadopago/pending', [SubscriptionController::class, 'pending'])->name('subscriptions.mercadopago.pending');
});

// Public Webhook Listener
Route::post('/subscriptions/mercadopago/webhook', [SubscriptionController::class, 'webhook'])->name('subscriptions.mercadopago.webhook');

Route::post('/games/{gameId}/rate', [RatingController::class, 'store'])->name('rating.store')->middleware('auth');

Route::middleware(['auth', 'logout.banned'])->group(function () {
    Route::post('/comments/{type}/{id}', [CommentController::class, 'store'])
        ->where(['type' => '[a-z]+', 'id' => '[0-9]+'])
        ->name('comments.store');

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');
});

Route::middleware(['auth', 'logout.banned'])->prefix('blog')->group(function () {
    Route::get('/create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/store', [BlogController::class, 'store'])->name('blog.store');
    Route::get('/{id}/edit', [BlogController::class, 'edit'])->name('blog.edit');
    Route::put('/update', [BlogController::class, 'update'])->name('blog.update');

    Route::get('/{id}/confirm-delete', [BlogController::class, 'confirmDelete'])->name('blog.confirm-delete');
    Route::delete('/{id}', [BlogController::class, 'destroy'])->name('blog.delete');
});

Route::get('/blog/{id}', [BlogController::class, 'show'])
    ->where('id', '[0-9]+')
    ->name('blog.view');

Route::get('/blogs', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blogs/author/{id}', [BlogController::class, 'byAuthor'])
    ->where('id', '[0-9]+')
    ->name('blog.author');


Route::middleware(['auth', 'logout.banned'])->group(function () {
    Route::post('/image/upload-temp', [ImageController::class, 'uploadTempImage'])
        ->name('image.upload-temp');


});

Route::middleware(['auth'])->group(function () {
    Route::post('/image/clear-temp', [ImageController::class, 'clearTempImages'])
        ->name('image.clear-temp');
    Route::post('/image/delete-temp/{index}', [ImageController::class, 'deleteTempImage'])
        ->name('image.delete-temp');
});

Route::get('/library/user/{id}', [LibraryController::class, 'userLibrary'])->name('library.user');
Route::get('/library', [LibraryController::class, 'index'])->name('library');


Route::middleware(['auth', 'logout.banned'])->group(function () {
    Route::post('/library/{id}/add', [LibraryController::class, 'add'])
        ->where('id', '[0-9]+')
        ->name('library.add');
    Route::delete('/library/remove/{game}', [LibraryController::class, 'remove'])->name('library.remove');
    Route::patch('/library/{game}/hours', [LibraryController::class, 'updateHours'])
        ->name('library.updateHours');
});

Route::get('/forum', [ThreadController::class, 'forum'])->name('forum');
Route::get('/forum/thread/{id}', [ThreadController::class, 'view'])
    ->where('id', '[0-9]+')
    ->name('forum.thread');

Route::middleware(['auth'])->prefix('forum')->group(function () {
    Route::get('/create', [ThreadController::class, 'create'])->name('forum.threads.create');
    Route::post('/store', [ThreadController::class, 'store'])->name('forum.threads.store');
});

// Projects
Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
Route::get('/projects/{id}', [ProjectController::class, 'view'])
    ->where('id', '[0-9]+')
    ->name('projects.view');

Route::get('/projects/{id}/contributions',
        [App\Http\Controllers\ProjectController::class, 'contributions']
    )
    ->name('projects.contributions');

Route::middleware(['auth'])->prefix('projects')->name('projects.')->group(function () {

    // Global Project Routes
    Route::get('/create', [ProjectController::class, 'create'])->name('create');
    Route::post('/', [ProjectController::class, 'store'])->name('store');

    Route::prefix('invitations')->name('invitations.')->group(function () {
        Route::get('/', [ProjectInvitationController::class, 'index'])->name('index');
        Route::post('/{invitation}/accept', [ProjectInvitationController::class, 'accept'])->name('accept');
        Route::post('/{invitation}/decline', [ProjectInvitationController::class, 'decline'])->name('decline');
    });

    // Single Project Scoped Routes ({project} Route Model Binding)
    Route::prefix('{project}')->group(function () {

        // Project Lifecycle & Actions
        Route::get('/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::put('/', [ProjectController::class, 'update'])->name('update');
        Route::delete('/', [ProjectController::class, 'destroy'])->name('delete');
        Route::post('/approve', [ProjectController::class, 'approve'])->name('approve');
        Route::post('/fork', [ProjectController::class, 'fork'])->name('fork'); // Updated to name('fork')

        // Team Management
        Route::prefix('editors')->name('editors.')->group(function () {
            Route::post('/attach', [ProjectController::class, 'attachEditor'])->name('attach');
            Route::delete('/detach/{user}', [ProjectController::class, 'detachEditor'])->name('detach');
        });

        Route::prefix('participants')->name('participants.')->group(function () {
            Route::post('/attach', [ProjectController::class, 'attachParticipant'])->name('attach');
            Route::delete('/detach/{user}', [ProjectController::class, 'detachParticipant'])->name('detach');
        });

        Route::get('/invite', [ProjectInvitationController::class, 'create'])->name('invite.create');
        Route::post('/invite', [ProjectInvitationController::class, 'store'])->name('invite');

        // Hiring / Tickets
        Route::post('/request-tickets', [HirePositionController::class, 'requestMoreTickets'])
            ->name('request-tickets');
        Route::post('/request-position-slots', [HirePositionController::class, 'requestPositionSlots'])
            ->name('request-position-slots');

        Route::post('/request-approval', [ProjectController::class, 'requestApproval'])
        ->name('request-approval');

    });
});

Route::get('/projects/{project}/vacancies', [HirePositionController::class, 'index'])
    ->name('projects.vacancies');
// Route::post('/positions/{position}/apply', [HirePositionController::class, 'apply'])
//     ->name('positions.apply')
//     ->middleware('auth');
// Route::post('/projects/{project}/debug-vacancies', [HirePositionController::class, 'debugSeed'])
//     ->name('projects.debug-vacancies')
//     ->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::post('/positions/{position}/apply', [HirePositionController::class, 'apply'])
        ->name('positions.apply');
    Route::post('/projects/{project}/debug-vacancies', [HirePositionController::class, 'debugSeed'])
        ->name('projects.debug-vacancies');
    Route::get('/projects/{project}/vacancies/applicants', [HirePositionController::class, 'applicants'])->name('projects.vacancies.applicants');
    Route::post('/tickets/{ticket}/review', [HirePositionController::class, 'reviewTicket'])->name('tickets.review');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/projects/{project_id}/mechanics', [MechanicController::class, 'storeForProject'])
        ->name('projects.mechanics.store');
    Route::post('/games/{game_id}/mechanics', [MechanicController::class, 'storeForGame'])
        ->name('games.mechanics.store');
    Route::post('/forum/comments/{comment}/propose-mechanic', [MechanicController::class, 'storeProposedFromComment'])
        ->name('forum.comments.mechanic.store');
    Route::put('/mechanics/{mechanic_id}', [MechanicController::class, 'update'])
        ->name('mechanics.update');
    Route::delete('/mechanics/{mechanic_id}', [MechanicController::class, 'destroy'])
        ->name('mechanics.destroy');

    Route::get('/mechanics/search', [MechanicController::class, 'search'])
        ->name('mechanics.search');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/comments/{comment}/vote', [VoteController::class, 'voteComment'])
        ->name('comments.vote');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/friends', [FriendController::class, 'index'])->name('friends.index');
    Route::get('/users/{user}/friends', [FriendController::class, 'view'])->name('friends.view');
    Route::post('/friends/send/{user}', [FriendController::class, 'sendRequest'])->name('friends.send');
    Route::post('/friends/accept/{user}', [FriendController::class, 'acceptRequest'])->name('friends.accept');
    Route::delete('/friends/remove/{user}', [FriendController::class, 'removeFriend'])->name('friends.remove');
});

Route::get('/users', [UserController::class, 'index'])->name('users.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/messages/{user?}', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages/{user}', [MessageController::class, 'store'])->name('messages.store');
});

Route::middleware(['auth'])->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/{notification}/read', [NotificationController::class, 'readAndRedirect'])->name('read');
    Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
});

Route::get('/storage/{path}', function (string $path) {
    $path = ltrim($path, '/');

    if (config('filesystems.disks.public.driver') === 'local') {
        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }

    $url = Storage::disk('public')->url($path);

    if (str_starts_with($url, url('/storage/'))) {
        abort(404);
    }

    return redirect()->away($url, 302);
})->where('path', '.*')->name('storage.proxy');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


require __DIR__.'/auth.php';
