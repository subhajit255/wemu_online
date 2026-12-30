<?php

use \App\Http\Controllers\Api\AnalyticsController;
use \App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ArtistController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CmsController;
use App\Http\Controllers\Api\CommonController;
use App\Http\Controllers\Api\HelpAndSupportController;
use App\Http\Controllers\Api\MasterController;
use App\Http\Controllers\Api\PlayerController;
use App\Http\Controllers\Api\SongController;
use App\Http\Controllers\Api\StripeWebhookController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::controller(AuthController::class)->group(function () {
    Route::post('/signup', 'signup')->name('signup');
    Route::post('/login', 'login')->name('login');
    Route::post('/login/verification', 'loginVerification')->name('login.verification');
    Route::post('/resend-otp', 'resendOtp')->name('resend.otp');
    Route::post('/login-email', 'loginViaEmail')->name('login-email');
    Route::post('/logout', 'logout')->name('logout');
    Route::post('/forgot/password', 'forgotPassword')->name('forgot.password');
    Route::post('/change/password', 'changePassword')->name('change.password');
    Route::post('/reset/password', 'resetPassword')->name('reset.password');

    Route::post('/forgot/pin', 'forgotPin')->name('forgot.pin');
    Route::post('/verify/pin', 'verifyPin')->name('verify.pin');
    Route::post('/change/pin', 'changePin')->name('change.pin');

    Route::post('/category/list', 'categoryList')->name('category.list');
    Route::get('/service/frequency/list', 'serviceFrequencyList')->name('service.frequency.list');
    Route::get('/setting', 'setting')->name('setting');
    Route::get('/feature', 'feature')->name('feature');
    Route::get('/cms', 'cms')->name('cms');
    Route::get('/faq', 'faq')->name('faq');
    Route::post('/contact-us', 'contactUs')->name('contact.us');
    Route::post('/social-login', 'socialLogin')->name('social.login');
});
Route::controller(CmsController::class)->group(function () {
    Route::get('/pages', 'cmsPages')->name('pages');
});

Route::controller(CommonController::class)->group(function () {
    Route::match(['get', 'post'], '/get-error', 'getError')->name('get.error');
    Route::match(['get', 'post'], '/common/get-error', 'getError')->name('common.get-error');
});

Route::controller(MasterController::class)->group(function () {
    Route::get('/albums', 'albums')->name('albums');
    Route::get('/genres', 'genres')->name('genres');
    Route::post('/song/increase-play-count/{id}', 'songsCountIncrease')->name('song.increase-play-count');
    Route::get('/songs-by-album/{albumId}', 'songsByAlbum')->name('songs.by.album');
    Route::get('/songs-by-genre/{genreId}', 'songsByGenre')->name('songs.by.genre');
});
Route::controller(SubscriptionController::class)->group(function () {
    Route::get('/subscriptions', 'subscriptions')->name('subscriptions');
});

Route::middleware('auth.optional:api')->controller(ArtistController::class)->group(function () {
    Route::get('/artists', 'artists')->name('artists');
    Route::get('/artist/details/{id}', 'artistDetails')->name('artist.details');
    Route::get('/artist/songs/{id}', 'artistSongs')->name('artist.songs');
    Route::get('/artist/albums/{id}', 'artistAlbums')->name('artist.albums');
});

Route::middleware('auth.optional:api')->controller(PlayerController::class)->group(function () {
    Route::get('/player/queue', 'playerQueue')->name('player.queue');
});

Route::middleware('auth:api')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/dashboard/section-details', [DashboardController::class, 'sectionDetails'])->name('user.dashboard.sectionDetails');
    Route::get('/artist/analytics/streams', [AnalyticsController::class, 'artistStreamsChart'])->name('artist.analytics.streams');

    Route::controller(SubscriptionController::class)->group(function () {
        Route::post('/user/subscription/purchase', 'purchase')->name('user.subscription.purchase');
        Route::post('/user/subscription/update-payment-method', 'updatePaymentMethod')->name('user.subscription.update-payment-method');
        Route::get('/user/subscription/cancel', 'cancel')->name('user.subscription.cancel');
    });
    Route::controller(AuthController::class)->group(function () {
        Route::post('/logout', 'logout')->name('logout');
        Route::get('my-profile', 'myProfile')->name('my-profile');
        Route::post('update-profile', 'updateProfile')->name('update-profile');
    });
    Route::controller(MasterController::class)->group(function () {
        Route::post('/song/add-play-history/{id}', 'songsPlayed')->name('song.add-play-history');
    });
    Route::controller(UserController::class)->group(function () {
        Route::get('/recently-played', 'recentlyPlayedSongs')->name('recently.played');
        Route::get('/toggle-song-like/{songId}', 'toggleSongLike')->name('toggle.song.like');
        Route::get('/liked-songs', 'likedSong')->name('liked.songs');
        Route::get('/made-for-you', 'madeForYouSongs')->name('made.for.you');
        Route::get('/toggle-artist-follow/{artistId}', 'toggleArtistFollow')->name('toggle.artist.follow');
        Route::post('/toggle-artist-preference', 'toggleArtistPreference')->name('toggle.artist.preference');
        Route::get('/favourite-artists', 'favouriteArtists')->name('favourite.artists');
    });
    Route::controller(SongController::class)->group(function () {
        Route::post('/playlist/create-or-update', 'createUpdatePlaylist')->name('playlist.create-or-update');
        Route::get('/playlist/my-playlists', 'myPlayLists')->name('playlist.my-playlists');
        Route::get('/playlist/songs-to-add', 'songsToAdd')->name('playlist.songs-to-add');
        Route::post('/playlist/add-remove-song', 'songAddRemovePlayList')->name('playlist.add-remove-song');
        Route::get('/playlist/details/{playlistId}', 'playListDetails')->name('playlist.details');
        Route::get('/playlist/delete/{playlistId}', 'deletePlaylist')->name('playlist.delete');
        Route::post('/playlist/bulk-add-remove-song', 'bulkSongAddRemovePlayList')->name('playlist.bulk-add-remove-song');
        Route::get('/recommend-songs', 'recomendateSongs')->name('recommend.songs');
        Route::get('/radio/artist/{artistId}', 'artistRadio')->name('radio.artist');
        Route::post('/search', 'searchSongs')->name('search.songs');
        Route::get('/trending-search-items', 'trendingSearches')->name('trending.search.items');
        Route::get('/biggest-hits', 'biggestHits')->name('biggest.hits');
        Route::get('/song/skip', 'skipSong')->name('song.skip');
        Route::get('/song/details/{id}', 'songDetails')->name('song.details');
    });
    Route::controller(SubscriptionController::class)->group(function () {
        Route::get('/my-current-subscription', 'myCurrentSubscription')->name('my-current-subscription');
    });
    Route::controller(HelpAndSupportController::class)->group(function () {
        Route::get('/support-articles', 'supportArticles')->name('support.articles');
        Route::post('/raise-help', 'raiseHelp')->name('raise.help');
    });
});

Route::post('/stripe/webhook', [StripeWebhookController::class, 'handleWebhook'])->name('api.stripe.webhook');

Route::post('/cron/publish-scheduled-songs', function () {

    Artisan::call('songs:publish-scheduled');

    return response()->json([
        'success' => true,
        'message' => 'Scheduled songs command executed successfully.'
    ]);
});


Route::post('/cron/publish-scheduled-albums', function () {

    Artisan::call('albums:publish-scheduled');

    return response()->json([
        'success' => true,
        'message' => 'Scheduled albums command executed successfully.'
    ]);
});
