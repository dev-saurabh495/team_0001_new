
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController as UserDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ContactMessageController;
use Laravel\Socialite\Facades\Socialite;

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Auth\GoogleController;


/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::view('/about', 'Web.pages.about')
    ->name('about');

Route::view('/header', 'Web.components.header')
    ->name('header');

Route::view('/activities', 'Web.pages.activities')
    ->name('activities');

Route::view('/events', 'Web.pages.events')
    ->name('events');

Route::view('/new-year', 'Web.pages.new-year')
    ->name('new-year');

Route::view('/gallery', 'Web.pages.gallery')
    ->name('gallery');

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'submit'])
    ->name('contact.submit');

Route::get('/join', function () {
    return view('Web.pages.join');
})->name('join');

Route::view('/terms-and-conditions', 'Web.pages.terms')
    ->name('terms');

Route::view('/faq', 'Web.pages.faq')
    ->name('faq');

Route::view('/community-guidelines', 'Web.pages.community-guidelines')
    ->name('community.guidelines');

Route::view('/privacy-policy', 'Web.pages.privacy')
    ->name('privacy');


/*
|--------------------------------------------------------------------------
| Language Routes
|--------------------------------------------------------------------------
*/

Route::get('/language/{locale}', function ($locale) {

    if (!in_array($locale, ['en', 'hi'])) {
        abort(404);
    }

    session()->put('locale', $locale);

    return redirect()->back();
})->name('language');


/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Member Dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('dashboard');

    // User Notifications
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');

    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])
        ->name('notifications.read-all');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Change Password
    Route::get('/change-password', [ProfileController::class, 'changePassword'])
        ->name('profile.password');

    Route::put('/change-password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');
});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/


Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Existing admin routes...

        Route::get('/notifications', [AdminDashboardController::class, 'notifications'])
            ->name('notifications.index');

        Route::get('/notifications/data', [AdminDashboardController::class, 'notificationsData'])
            ->name('notifications.data');

        Route::post('/notifications/{id}/read', [AdminDashboardController::class, 'markNotificationAsRead'])
            ->name('notifications.read');

        Route::post('/notifications/read-all', [AdminDashboardController::class, 'markAllNotificationsAsRead'])
            ->name('notifications.readAll');
    });


Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('/messages', [ContactMessageController::class, 'index'])
            ->name('messages.index');

        Route::get('/messages/data', [ContactMessageController::class, 'data'])
            ->name('messages.data');


        Route::patch('/messages/{message}/status', [
            ContactMessageController::class,
            'updateStatus'
        ])->name('messages.status');
    });


/*
|--------------------------------------------------------------------------
| Google Authentication
|--------------------------------------------------------------------------
*/

Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

Route::get('/test-google-oauth', function () {

    return Socialite::driver('google')->redirect();
});


require __DIR__ . '/auth.php';
