<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MediaActionController;
use App\Http\Controllers\Guest\AgendaController;
use App\Http\Controllers\Guest\ContactController;
use App\Models\Media;
use App\Models\Kategori;
use App\Models\Album;

// ----------------------
// 🏠 HALAMAN USER (PUBLIC)
// ----------------------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda');
Route::get('/agenda/{agenda}', [AgendaController::class, 'show'])->name('agenda.show');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'send'])->name('contact.send');

Route::get('/media/{media}', function (Media $media) {
    $media->loadCount('likes', 'comments');
    return view('guest.media_show', compact('media'));
})->name('media.show');

Route::get('/galeri', function (Request $request) {
    $q = $request->get('q');
    $kategoriId = $request->get('album');

    // Ambil semua kategori aktif
    $categories = Kategori::where('status', 1)
        ->orderBy('nama')
        ->pluck('nama', 'id');

    // Query media
    $builder = Media::query()
        ->where('tipe', 'foto')
        ->when($kategoriId, fn($qb) => $qb->where('kategori_id', $kategoriId))
        ->withCount(['likes', 'comments']);

    // Filter pencarian
    $builder->when($q, function ($qb) use ($q) {
        $qb->where('judul', 'like', "%$q%");
    });

    $media = $builder->latest()->paginate(12)->withQueryString();

    return view('guest.gallery', [
        'media' => $media,
        'q' => $q,
        'albumId' => $kategoriId,
        'categories' => $categories,
    ]);
})->name('gallery');





Route::get('/media/{media}/comments', [CommentController::class, 'index'])->name('media.comments.index');
Route::get('/media/{media}/download', [MediaActionController::class, 'download'])->name('media.download');

Route::middleware('auth')->group(function () {
    Route::post('/media/{media}/like', [LikeController::class, 'store'])->name('media.like');
    Route::delete('/media/{media}/like', [LikeController::class, 'destroy'])->name('media.unlike');

    Route::post('/media/{media}/comments', [CommentController::class, 'store'])->name('media.comments.store');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout (POST & GET biar aman)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/logout', function (Request $request) {
    if (Auth::check()) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
    return redirect()->route('home');
});

// ----------------------
// 🧭 DASHBOARD ADMIN (split routes)
// ----------------------
require __DIR__ . '/admin.php';
