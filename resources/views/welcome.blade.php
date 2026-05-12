<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Six Videos') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 font-sans text-zinc-950 antialiased">
    @php
        $categories = ['Semua', 'Coding', 'Musik', 'Gaming', 'Podcast', 'Live', 'Belajar', 'Kuliner', 'Travel', 'Film', 'Olahraga'];
        $queue = [
            ['seed' => 'six-queue-1', 'duration' => '12:48', 'title' => 'Workflow editing cepat untuk konten harian', 'channel' => 'Editor Lab', 'views' => '42 rb ditonton'],
            ['seed' => 'six-queue-2', 'duration' => '08:21', 'title' => 'Review kamera compact untuk vlogger', 'channel' => 'Gear Talk', 'views' => '86 rb ditonton'],
            ['seed' => 'six-queue-3', 'duration' => '31:04', 'title' => 'Live coding dashboard analytics video', 'channel' => 'Code Nusantara', 'views' => '19 rb ditonton'],
        ];
        $videos = [
            ['seed' => 'six-video-1', 'duration' => '18:32', 'title' => 'Tutorial Laravel untuk aplikasi streaming video', 'channel' => 'Code Nusantara', 'views' => '74 rb ditonton', 'age' => '2 hari lalu', 'avatar' => 'CN'],
            ['seed' => 'six-video-2', 'duration' => '09:47', 'title' => 'Setup lighting meja kerja yang hemat budget', 'channel' => 'Studio Hijau', 'views' => '112 rb ditonton', 'age' => '5 hari lalu', 'avatar' => 'SH'],
            ['seed' => 'six-video-3', 'duration' => '24:10', 'title' => 'Membuat thumbnail yang mudah diklik tanpa clickbait', 'channel' => 'Creator Notes', 'views' => '51 rb ditonton', 'age' => '1 minggu lalu', 'avatar' => 'CN'],
            ['seed' => 'six-video-4', 'duration' => '14:05', 'title' => 'Podcast: masa depan platform video lokal', 'channel' => 'Daily Tech', 'views' => '36 rb ditonton', 'age' => '3 hari lalu', 'avatar' => 'DT'],
            ['seed' => 'six-video-5', 'duration' => '06:54', 'title' => 'Tips upload video agar kualitas tetap tajam', 'channel' => 'Editor Lab', 'views' => '89 rb ditonton', 'age' => '4 hari lalu', 'avatar' => 'EL'],
            ['seed' => 'six-video-6', 'duration' => '41:20', 'title' => 'Membangun komunitas channel dari 100 subscriber', 'channel' => 'Growth Room', 'views' => '27 rb ditonton', 'age' => '6 hari lalu', 'avatar' => 'GR'],
            ['seed' => 'six-video-7', 'duration' => '11:36', 'title' => 'Review mikrofon wireless untuk kreator mobile', 'channel' => 'Gear Talk', 'views' => '63 rb ditonton', 'age' => '8 hari lalu', 'avatar' => 'GT'],
            ['seed' => 'six-video-8', 'duration' => '22:18', 'title' => 'Analisis desain beranda aplikasi video modern', 'channel' => 'UX Studio', 'views' => '44 rb ditonton', 'age' => '2 minggu lalu', 'avatar' => 'UX'],
            ['seed' => 'six-video-9', 'duration' => '16:09', 'title' => 'Membaca analytics channel tanpa kehilangan fokus', 'channel' => 'Growth Room', 'views' => '31 rb ditonton', 'age' => '9 hari lalu', 'avatar' => 'GR'],
            ['seed' => 'six-video-10', 'duration' => '27:45', 'title' => 'Membuat video course yang nyaman diikuti', 'channel' => 'Belajar Studio', 'views' => '58 rb ditonton', 'age' => '2 minggu lalu', 'avatar' => 'BS'],
            ['seed' => 'six-video-11', 'duration' => '10:18', 'title' => 'Audio bersih untuk rekaman ruangan kecil', 'channel' => 'Sound Desk', 'views' => '95 rb ditonton', 'age' => '1 bulan lalu', 'avatar' => 'SD'],
            ['seed' => 'six-video-12', 'duration' => '35:02', 'title' => 'Behind the scene produksi episode mingguan', 'channel' => 'Studio Hijau', 'views' => '66 rb ditonton', 'age' => '3 minggu lalu', 'avatar' => 'SH'],
        ];
    @endphp

    <div
        x-data="{
            sidebarOpen: false,
            activeCategory: 'Semua',
            activeVideo: 'Membangun studio kreator video dari nol',
            searchFocused: false,
            notificationOpen: false
        }"
        class="min-h-screen bg-[linear-gradient(180deg,#ffffff_0%,#f6fbf7_48%,#f4f7f5_100%)]"
    >
        <header class="sticky top-0 z-40 border-b border-zinc-200/80 bg-white/90 shadow-sm shadow-zinc-200/40 backdrop-blur-xl">
            <div class="mx-auto grid h-auto max-w-[1720px] grid-cols-[1fr_auto] items-center gap-3 px-3 py-3 sm:px-5 lg:h-18 lg:grid-cols-[260px_minmax(280px,720px)_1fr] lg:gap-6 lg:py-0">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        class="grid size-10 shrink-0 place-items-center rounded-full border border-transparent text-zinc-800 transition hover:border-zinc-200 hover:bg-zinc-100 active:scale-95"
                        aria-label="Buka menu"
                        @click="sidebarOpen = !sidebarOpen"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 7h16M4 12h16M4 17h16" stroke-width="2.2" stroke-linecap="round"/></svg>
                    </button>

                    <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-3">
                        <span class="grid h-8 w-11 shrink-0 place-items-center rounded-lg bg-green-600 text-white shadow-lg shadow-green-600/20">
                            <svg class="ml-0.5 size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10-6.5-10-6.5Z"/></svg>
                        </span>
                        <span class="hidden truncate text-xl font-extrabold tracking-normal text-zinc-950 sm:block">Six Videos</span>
                    </a>
                </div>

                <form class="col-span-2 row-start-2 flex h-11 min-w-0 overflow-hidden rounded-full border border-zinc-200 bg-white shadow-sm shadow-zinc-200/50 transition focus-within:border-green-500 focus-within:ring-4 focus-within:ring-green-100 lg:col-span-1 lg:row-auto" action="#" role="search">
                    <input
                        type="search"
                        x-ref="search"
                        @focus="searchFocused = true"
                        @blur="searchFocused = false"
                        placeholder="Cari video, kreator, atau topik"
                        aria-label="Cari video"
                        class="min-w-0 flex-1 border-0 bg-transparent px-5 text-sm text-zinc-900 outline-none placeholder:text-zinc-400"
                    >
                    <button type="submit" class="grid w-14 shrink-0 place-items-center border-l border-zinc-200 bg-green-50 text-green-700 transition hover:bg-green-100" aria-label="Cari">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2.2"/><path d="m20 20-3.5-3.5" stroke-width="2.2" stroke-linecap="round"/></svg>
                    </button>
                </form>

                <div class="relative flex items-center justify-end gap-2">
                    <a href="{{ route('videos.upload') }}" class="inline-flex h-10 items-center gap-2 rounded-full bg-green-600 px-4 text-sm font-bold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 active:scale-95">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 5v14M5 12h14" stroke-width="2.2" stroke-linecap="round"/></svg>
                        <span class="hidden sm:inline">Upload</span>
                    </a>
                    <a href="{{ route('creator.studio') }}" class="hidden h-10 items-center rounded-full px-3 text-sm font-extrabold text-zinc-700 transition hover:bg-zinc-100 hover:text-green-800 xl:inline-flex">Studio</a>
                    <button
                        type="button"
                        class="relative hidden size-10 place-items-center rounded-full border border-transparent text-zinc-800 transition hover:border-zinc-200 hover:bg-zinc-100 active:scale-95 sm:grid"
                        aria-label="Notifikasi"
                        @click="notificationOpen = !notificationOpen"
                        @click.outside="notificationOpen = false"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" stroke-width="2.2" stroke-linejoin="round"/><path d="M10 21h4" stroke-width="2.2" stroke-linecap="round"/></svg>
                        <span class="absolute right-2 top-2 size-2 rounded-full bg-green-500"></span>
                    </button>
                    <div
                        x-cloak
                        x-show="notificationOpen"
                        x-transition.opacity.scale.origin.top.right
                        class="absolute right-10 top-12 w-72 rounded-lg border border-zinc-200 bg-white p-3 shadow-xl shadow-zinc-900/10"
                    >
                        <p class="text-sm font-bold text-zinc-950">Notifikasi terbaru</p>
                        <p class="mt-1 text-sm text-zinc-500">3 video baru dari channel langganan Anda.</p>
                    </div>
                    <a href="{{ route('login') }}" class="hidden h-10 items-center rounded-full px-3 text-sm font-extrabold text-zinc-700 transition hover:bg-zinc-100 hover:text-green-800 sm:inline-flex">Login</a>
                    <a href="{{ route('register') }}" class="grid size-10 place-items-center rounded-full bg-green-100 text-sm font-extrabold text-green-800 ring-1 ring-green-200 sm:w-auto sm:px-4">Daftar</a>
                </div>
            </div>
        </header>

        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-30 bg-zinc-950/30 lg:hidden" @click="sidebarOpen = false"></div>

        <div class="mx-auto grid max-w-[1720px] grid-cols-1 gap-6 px-3 py-4 sm:px-5 lg:grid-cols-[248px_minmax(0,1fr)] lg:px-7 lg:py-6">
            <aside
                class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full overflow-y-auto border-r border-zinc-200 bg-white p-3 shadow-2xl shadow-zinc-950/10 transition duration-300 lg:sticky lg:top-24 lg:z-10 lg:h-[calc(100vh-7rem)] lg:w-auto lg:translate-x-0 lg:border-r-0 lg:bg-transparent lg:p-0 lg:shadow-none"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                aria-label="Navigasi utama"
            >
                <div class="mb-3 flex items-center justify-between px-2 lg:hidden">
                    <span class="font-extrabold">Menu</span>
                    <button type="button" class="grid size-9 place-items-center rounded-full hover:bg-zinc-100" @click="sidebarOpen = false" aria-label="Tutup menu">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M6 6l12 12M18 6 6 18" stroke-width="2.2" stroke-linecap="round"/></svg>
                    </button>
                </div>

                <nav class="grid gap-1">
                    <a class="flex min-h-11 items-center gap-3 rounded-lg bg-green-50 px-3 text-sm font-bold text-green-800 transition hover:bg-green-100" href="#">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                        Beranda
                    </a>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="{{ route('videos.shorts') }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m10 8 6 4-6 4V8Z" stroke-width="2.2" stroke-linejoin="round"/><rect x="3" y="5" width="18" height="14" rx="3" stroke-width="2.2"/></svg>
                        Shorts
                    </a>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="#">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 6h16M4 12h16M4 18h16" stroke-width="2.2" stroke-linecap="round"/></svg>
                        Subscription
                    </a>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="{{ route('forum.index') }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 12a8 8 0 0 1-8 8H7l-4 3v-6a8 8 0 1 1 18-5Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                        Forum
                    </a>
                    <div class="my-3 h-px bg-zinc-200"></div>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="#">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 8v5l3 2" stroke-width="2.2" stroke-linecap="round"/><circle cx="12" cy="12" r="9" stroke-width="2.2"/></svg>
                        Riwayat
                    </a>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="#">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M5 5h14v16l-7-4-7 4V5Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                        Tersimpan
                    </a>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="#">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m7 11 5 5 5-5M12 4v12" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Download
                    </a>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="{{ route('creator.studio') }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 13h6V4H4v9Zm10 7h6V4h-6v16ZM4 20h6v-5H4v5Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                        Creator Studio
                    </a>
                    <div class="my-3 h-px bg-zinc-200"></div>
                    <p class="px-3 pb-1 pt-2 text-xs font-extrabold uppercase text-zinc-500">Channel</p>
                    @foreach (['Code Nusantara', 'Studio Hijau', 'Daily Tech', 'Editor Lab'] as $channel)
                        <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="#">
                            <span class="size-6 rounded-full bg-gradient-to-br from-green-500 to-emerald-400"></span>
                            {{ $channel }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <main class="min-w-0">
                <nav class="sticky top-[116px] z-20 -mx-3 mb-4 flex gap-2 overflow-x-auto bg-zinc-50/90 px-3 pb-3 pt-1 backdrop-blur sm:-mx-5 sm:px-5 lg:top-18 lg:-mx-7 lg:px-7" aria-label="Kategori video">
                    @foreach ($categories as $category)
                        <button
                            type="button"
                            @click="activeCategory = '{{ $category }}'"
                            class="shrink-0 rounded-full border px-4 py-2 text-sm font-bold transition active:scale-95"
                            :class="activeCategory === '{{ $category }}' ? 'border-green-600 bg-green-600 text-white shadow-lg shadow-green-600/20' : 'border-zinc-200 bg-white text-zinc-700 hover:border-green-200 hover:bg-green-50 hover:text-green-800'"
                        >
                            {{ $category }}
                        </button>
                    @endforeach
                </nav>

                <section class="grid gap-5 rounded-lg border border-zinc-200 bg-white p-3 shadow-sm shadow-zinc-200/60 lg:grid-cols-[minmax(0,1.5fr)_minmax(320px,0.55fr)] lg:p-4" aria-labelledby="featured-title">
                    <div class="group relative min-h-[280px] overflow-hidden rounded-lg bg-zinc-900 shadow-lg shadow-zinc-900/10 sm:min-h-[360px] lg:min-h-[430px]">
                        <img src="https://picsum.photos/seed/six-video-featured/1200/675" alt="" class="absolute inset-0 size-full object-cover transition duration-500 group-hover:scale-[1.03]">
                        <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-black/10 to-black/70"></div>
                        <button
                            type="button"
                            class="absolute left-1/2 top-1/2 grid size-18 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full bg-green-600 text-white shadow-2xl shadow-black/30 transition hover:scale-105 hover:bg-green-500 active:scale-95"
                            aria-label="Putar video unggulan"
                            @click="window.location.href = '{{ route('videos.show', 'six-video-featured') }}'"
                        >
                            <svg class="ml-1 size-8" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5Z"/></svg>
                        </button>
                        <div class="absolute inset-x-4 bottom-4 flex flex-col gap-3 text-white sm:inset-x-5 sm:bottom-5 sm:flex-row sm:items-end sm:justify-between">
                            <div class="min-w-0">
                                <p class="mb-2 inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-bold backdrop-blur">Sedang diputar</p>
                                <h1 id="featured-title" class="max-w-3xl text-2xl font-extrabold leading-tight tracking-normal sm:text-3xl" x-text="activeVideo"></h1>
                                <p class="mt-2 text-sm text-white/80">Studio Hijau &middot; 128 rb ditonton &middot; streaming sekarang</p>
                            </div>
                            <span class="w-fit rounded-full bg-green-600 px-3 py-2 text-xs font-extrabold shadow-lg shadow-green-900/20">LIVE</span>
                        </div>
                    </div>

                    <div class="grid content-start gap-4 rounded-lg bg-zinc-50 p-3 lg:bg-transparent lg:p-0">
                        <div class="flex items-center justify-between gap-4">
                            <h2 class="text-lg font-extrabold tracking-normal text-zinc-950">Lanjut ditonton</h2>
                            <a class="text-sm font-extrabold text-green-700 transition hover:text-green-800" href="#">Lihat semua</a>
                        </div>

                        @foreach ($queue as $item)
                            <button type="button" class="group grid grid-cols-[116px_minmax(0,1fr)] gap-3 text-left" @click="activeVideo = '{{ $item['title'] }}'">
                                <span class="relative aspect-video overflow-hidden rounded-lg bg-green-100">
                                    <img src="https://picsum.photos/seed/{{ $item['seed'] }}/360/204" alt="" class="size-full object-cover transition duration-300 group-hover:scale-105">
                                    <span class="absolute bottom-2 right-2 rounded-md bg-zinc-950/90 px-1.5 py-0.5 text-xs font-extrabold text-white">{{ $item['duration'] }}</span>
                                </span>
                                <span class="min-w-0">
                                    <span class="line-clamp-2 text-sm font-bold leading-snug text-zinc-950 group-hover:text-green-700">{{ $item['title'] }}</span>
                                    <span class="mt-1 block text-xs leading-5 text-zinc-500">{{ $item['channel'] }} &middot; {{ $item['views'] }}</span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                </section>

                <section class="mt-7" aria-labelledby="recommended-title">
                    <div class="mb-4 flex items-center justify-between gap-4">
                        <div>
                            <h2 id="recommended-title" class="text-xl font-extrabold tracking-normal text-zinc-950">Rekomendasi untuk Anda</h2>
                            <p class="mt-1 text-sm text-zinc-500">Konten terbaru berdasarkan kategori <span class="font-bold text-green-700" x-text="activeCategory"></span>.</p>
                        </div>
                        <button type="button" class="hidden rounded-full border border-zinc-200 bg-white px-4 py-2 text-sm font-bold text-green-700 transition hover:border-green-200 hover:bg-green-50 sm:inline-flex">Refresh</button>
                    </div>

                    <div class="grid gap-x-5 gap-y-8 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                        @foreach ($videos as $video)
                            <a class="group min-w-0" href="{{ route('videos.show', $video['seed']) }}">
                                <span class="relative block aspect-video overflow-hidden rounded-lg bg-green-100 shadow-sm shadow-zinc-200/70">
                                    <img src="https://picsum.photos/seed/{{ $video['seed'] }}/640/360" alt="" class="size-full object-cover transition duration-300 group-hover:scale-105">
                                    <span class="absolute bottom-2 right-2 rounded-md bg-zinc-950/90 px-1.5 py-0.5 text-xs font-extrabold text-white">{{ $video['duration'] }}</span>
                                </span>
                                <span class="mt-3 grid grid-cols-[40px_minmax(0,1fr)] gap-3">
                                    <span class="grid size-10 place-items-center rounded-full bg-green-100 text-xs font-black text-green-800 ring-1 ring-green-200">{{ $video['avatar'] }}</span>
                                    <span class="min-w-0">
                                        <span class="line-clamp-2 text-[15px] font-bold leading-snug text-zinc-950 group-hover:text-green-700">{{ $video['title'] }}</span>
                                        <span class="mt-1 block text-sm text-zinc-500">{{ $video['channel'] }}</span>
                                        <span class="mt-0.5 block text-sm text-zinc-500">{{ $video['views'] }} &middot; {{ $video['age'] }}</span>
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
