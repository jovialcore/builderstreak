<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {

    return view('homepage');
})->name('index');



Route::get('/something-went-wrong', function () {
    return view('Errors.500');
})->name('500');


Auth::routes([
    'login' => false,
    'register' => false, 
    'reset' => false, 
    'verify' => false,
]);

Route::get('/dev/login', function () {
    if (app()->environment('local')) {
        $user = \App\Models\User::where('email', 'chidi@builderstreak.com')->first();
        if ($user) {
            \Illuminate\Support\Facades\Auth::login($user);
            return redirect('/dashboard');
        }
        return 'User not found.';
    }
    abort(404);
});



Route::prefix('/auth')->name('auth.')->group(function () {

    Route::get('/redirect', [App\Http\Controllers\GoogleAuthenticationController::class, 'redirect'])->name('redirect');

    Route::get('/callback', [App\Http\Controllers\GoogleAuthenticationController::class, 'callback'])->name('callback');

    Route::get('/authorize', [App\Http\Controllers\GoogleAuthenticationController::class, 'continueWithGoogle'])->name('continueWithGoogle');
});



Route::prefix('/streak')->name('streak.')->group(function () {

    Route::middleware(['private-streak'])->group(function () {

        Route::get('/streak-story/{urlSlug}', [App\Http\Controllers\StreakController::class, 'streakStory'])->name('story');


        Route::get('/generate-story/timeline/{urlSlug}/{startDate}/{endDate}', [App\Http\Controllers\StreakController::class, 'generateStoryTimeline'])->name('generate-story-timeline');
    });
});



Route::prefix('/blog')->name('blog.')->group(function(){


    Route::get('/posts', [App\Http\Controllers\BlogController::class, 'allPosts'])->name('allposts');

    Route::get('/{post}', [App\Http\Controllers\BlogController::class, 'viewPost'])->name('post');
});
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');


    Route::prefix('/streak')->name('streak.')->group(function () {

        Route::get('/x/authorize/redirect', [App\Http\Controllers\xAuthorizerController::class, 'redirect'])->name('x-authorize.redirect');


        Route::get('/x/authorize/callback', [App\Http\Controllers\xAuthorizerController::class, 'callback'])->name('x-authorize.callback');


        Route::middleware('xauth')->group(function () {

            Route::get('/create', [App\Http\Controllers\StreakController::class, 'createStreak'])->name('create');

            Route::post('/store', [App\Http\Controllers\StreakController::class, 'store'])->name('store');


            Route::get('/fetch/all/tweet/http', [App\Http\Controllers\StreakController::class, 'fetcher'])->name('fetcher');


            Route::get('/view/{urlSlug}', [App\Http\Controllers\StreakController::class, 'viewStreak'])->name('view');


            Route::post('/make-sharable', [App\Http\Controllers\ShareController::class, 'toggleSharable'])->name('toggle-sharable');
        });

        Route::post('logout', [LoginController::class, 'logout']);
    });
});

// GitHub Integration Routes
Route::prefix('github')->name('github.')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\GitHubController::class, 'index'])->name('index');
    Route::get('/authorize', [App\Http\Controllers\GitHubController::class, 'redirectToGitHub'])->name('authorize');
    
    Route::get('/auth/callback', [App\Http\Controllers\GitHubController::class, 'handleGitHubCallback'])->name('callback');
    Route::post('/select-project', [App\Http\Controllers\GitHubController::class, 'selectProject'])->name('select-project');
    Route::get('/tracking-options', [App\Http\Controllers\GitHubController::class, 'showTrackingOptions'])->name('tracking-options');
    Route::post('/start-tracking', [App\Http\Controllers\GitHubController::class, 'startTracking'])->name('start-tracking');
    Route::get('/activity/{repository}', [App\Http\Controllers\GitHubController::class, 'showActivity'])
        ->where('repository', '.*')
        ->name('activity');

});

Route::prefix('/account')->name('account.')->group(function () {


    Route::get('/', [App\Http\Controllers\ProfileController::class, 'index'])->name('index');

    Route::post('/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('update');

    Route::get('/billing', [App\Http\Controllers\ProfileController::class, 'billing'])->name('billing');
});
