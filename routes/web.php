<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/studio', function () {
    return view('studio.index');
})->name('creator.studio');

Route::get('/upload', function () {
    return view('videos.upload');
})->name('videos.upload');

Route::get('/shorts', function () {
    return view('videos.shorts');
})->name('videos.shorts');

Route::get('/forum', function () {
    return view('forum.index');
})->name('forum.index');

Route::get('/watch/{seed?}', function (?string $seed = 'six-video-featured') {
    $videos = [
        ['seed' => 'six-video-featured', 'duration' => '46:12', 'title' => 'Membangun studio kreator video dari nol', 'channel' => 'Studio Hijau', 'views' => '128 rb ditonton', 'age' => 'streaming sekarang', 'avatar' => 'SH', 'subscribers' => '418 rb subscriber'],
        ['seed' => 'six-video-1', 'duration' => '18:32', 'title' => 'Tutorial Laravel untuk aplikasi streaming video', 'channel' => 'Code Nusantara', 'views' => '74 rb ditonton', 'age' => '2 hari lalu', 'avatar' => 'CN', 'subscribers' => '224 rb subscriber'],
        ['seed' => 'six-video-2', 'duration' => '09:47', 'title' => 'Setup lighting meja kerja yang hemat budget', 'channel' => 'Studio Hijau', 'views' => '112 rb ditonton', 'age' => '5 hari lalu', 'avatar' => 'SH', 'subscribers' => '418 rb subscriber'],
        ['seed' => 'six-video-3', 'duration' => '24:10', 'title' => 'Membuat thumbnail yang mudah diklik tanpa clickbait', 'channel' => 'Creator Notes', 'views' => '51 rb ditonton', 'age' => '1 minggu lalu', 'avatar' => 'CN', 'subscribers' => '96 rb subscriber'],
        ['seed' => 'six-video-4', 'duration' => '14:05', 'title' => 'Podcast: masa depan platform video lokal', 'channel' => 'Daily Tech', 'views' => '36 rb ditonton', 'age' => '3 hari lalu', 'avatar' => 'DT', 'subscribers' => '301 rb subscriber'],
        ['seed' => 'six-video-5', 'duration' => '06:54', 'title' => 'Tips upload video agar kualitas tetap tajam', 'channel' => 'Editor Lab', 'views' => '89 rb ditonton', 'age' => '4 hari lalu', 'avatar' => 'EL', 'subscribers' => '182 rb subscriber'],
        ['seed' => 'six-video-6', 'duration' => '41:20', 'title' => 'Membangun komunitas channel dari 100 subscriber', 'channel' => 'Growth Room', 'views' => '27 rb ditonton', 'age' => '6 hari lalu', 'avatar' => 'GR', 'subscribers' => '77 rb subscriber'],
        ['seed' => 'six-video-7', 'duration' => '11:36', 'title' => 'Review mikrofon wireless untuk kreator mobile', 'channel' => 'Gear Talk', 'views' => '63 rb ditonton', 'age' => '8 hari lalu', 'avatar' => 'GT', 'subscribers' => '139 rb subscriber'],
        ['seed' => 'six-video-8', 'duration' => '22:18', 'title' => 'Analisis desain beranda aplikasi video modern', 'channel' => 'UX Studio', 'views' => '44 rb ditonton', 'age' => '2 minggu lalu', 'avatar' => 'UX', 'subscribers' => '118 rb subscriber'],
    ];

    $video = collect($videos)->firstWhere('seed', $seed) ?? $videos[0];

    return view('videos.show', [
        'video' => $video,
        'recommended' => collect($videos)->reject(fn ($item) => $item['seed'] === $video['seed'])->values()->all(),
    ]);
})->name('videos.show');
