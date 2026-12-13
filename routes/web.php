<?php
use App\Http\Controllers\ProfileController;
use App\Models\GroupPost;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AdminGroupController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\NewsController;
Route::get('/', function () {

    $homePosts = GroupPost::with([
        'user',
        'group',
        'comments.user',
    ])
    ->withCount(['likes', 'comments'])
    ->where('status', 'approved')
    ->whereHas('group', function ($query) {
        $query->where('privacy', 'public');
    })
    ->latest()
    ->get();

    return view('home.index', compact('homePosts'));
})->name('home');
// ADMIN PANEL
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

   Route::get('/', [AdminDashboardController::class, 'index'])
    ->name('admin.index');

    Route::view('/berita', 'admin.news')->name('admin.news');

    Route::view('/games', 'admin.games')->name('admin.games');

    Route::get('/users', [AdminUserController::class, 'index'])
    ->name('admin.users');

    Route::get('/komunitas', [AdminGroupController::class, 'index'])
    ->name('admin.groups');

    Route::redirect('/pengguna', '/admin/users');

    Route::redirect('/game', '/admin/games');

});


// AUTENTIKASI
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');

    Route::get('/register', [AuthController::class, 'create'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.store');
        // LUPA PASSWORD
Route::get('/forgot-password', [PasswordResetController::class, 'create'])
    ->name('password.request');

Route::post('/forgot-password', [PasswordResetController::class, 'store'])
    ->name('password.email');

Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])
    ->name('password.reset');

Route::post('/reset-password', [PasswordResetController::class, 'update'])
    ->name('password.update');



});


Route::middleware('auth')->group(function () {

Route::put('/pengaturan/password', [SettingsController::class, 'updatePassword'])
    ->name('settings.password.update');
Route::put(
    '/komunitas/{id}/anggota/{memberId}/setujui',
    [GroupController::class, 'approveMember']
)->name('groups.approve-member');
Route::put('/admin/users/{id}/role', [AdminUserController::class, 'updateRole'])
    ->middleware(['auth', 'admin'])
    ->name('admin.users.updateRole');

Route::put(
    '/komunitas/{id}/anggota/{memberId}/tolak',
    [GroupController::class, 'rejectMember']
)->name('groups.reject-member');

Route::delete(
    '/komunitas/{id}/anggota/{memberId}',
    [GroupController::class, 'removeMember']
)->name('groups.remove-member');


Route::put(
    '/komunitas/{id}/anggota/{memberId}/role',
    [GroupController::class, 'updateRole']
)->name('groups.update-role');



Route::put('/postingan/{id}', [PostController::class, 'update'])
    ->name('posts.update');


Route::delete('/postingan/{id}', [PostController::class, 'destroy'])
    ->name('posts.destroy');

    Route::post('/komunitas/{id}/postingan', [PostController::class, 'store'])
        ->name('posts.store');

    Route::post('/postingan/{id}/like', [PostController::class, 'toggleLike'])
        ->name('posts.like');

    Route::post('/postingan/{id}/komentar', [PostController::class, 'comment'])
        ->name('posts.comment');

    Route::delete('/komentar/{id}', [PostController::class, 'destroyComment'])
        ->name('comments.destroy');
});


// LOGOUT

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/komunitas', [GroupController::class, 'index'])
    ->name('communities.index');

// DETAIL KOMUNITAS

    Route::post('/komunitas/{id}/bergabung', [GroupController::class, 'join'])
    ->middleware('auth')
    ->name('groups.join');
    
// BUAT KOMUNITAS
Route::middleware('auth')->group(function () {
    Route::get('/komunitas/buat', [GroupController::class, 'create'])
        ->name('groups.create');

    Route::post('/komunitas/buat', [GroupController::class, 'store'])
        ->name('groups.store');
        Route::get('/komunitas/{id}', [GroupController::class, 'show'])
    ->name('communities.show');
});

Route::get('/grup-saya', [GroupController::class, 'myGroups'])
    ->middleware('auth')
    ->name('groups.my');

Route::get('/berita', [NewsController::class, 'publicIndex'])
    ->name('news.index');

Route::get('/newstator/buat', [NewsController::class, 'create'])
    ->middleware('auth')
    ->name('newstator.create');

Route::post('/newstator', [NewsController::class, 'store'])
    ->middleware('auth')
    ->name('newstator.store');

Route::get('/newstator', [NewsController::class, 'index'])
    ->middleware('auth')
    ->name('newstator.index');

Route::get('/berita/{id}', [NewsController::class, 'show'])
    ->whereNumber('id')
    ->name('news.show');

Route::middleware('auth')->group(function () {
    Route::get('/profil/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profil/edit', [ProfileController::class, 'update'])
        ->name('profile.update');
});

Route::get('/newstator/{id}/edit', [NewsController::class, 'edit'])
    ->middleware('auth')
    ->name('newstator.edit');

Route::put('/newstator/{id}', [NewsController::class, 'update'])
    ->middleware('auth')
    ->name('newstator.update');

    Route::delete('/newstator/{id}', [NewsController::class, 'destroy'])
    ->middleware('auth')
    ->name('newstator.destroy');

Route::middleware('auth')->group(function () {
    Route::get('/pengaturan', function () {
        return view('settings.index');
    })->name('settings.index');
});
