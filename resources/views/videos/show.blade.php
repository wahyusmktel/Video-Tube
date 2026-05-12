<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $video['title'] }} - {{ config('app.name', 'Six Videos') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 font-sans text-zinc-950 antialiased">
    <div
        x-data="{
            subscribed: false,
            liked: false,
            saved: false,
            showDescription: false,
            notificationOpen: false
        }"
        class="min-h-screen bg-[linear-gradient(180deg,#ffffff_0%,#f6fbf7_52%,#f4f7f5_100%)]"
    >
        <header class="sticky top-0 z-40 border-b border-zinc-200/80 bg-white/90 shadow-sm shadow-zinc-200/40 backdrop-blur-xl">
            <div class="mx-auto grid h-auto max-w-[1720px] grid-cols-[1fr_auto] items-center gap-3 px-3 py-3 sm:px-5 lg:h-18 lg:grid-cols-[260px_minmax(280px,720px)_1fr] lg:gap-6 lg:py-0">
                <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-3">
                    <span class="grid h-8 w-11 shrink-0 place-items-center rounded-lg bg-green-600 text-white shadow-lg shadow-green-600/20">
                        <svg class="ml-0.5 size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10-6.5-10-6.5Z"/></svg>
                    </span>
                    <span class="hidden truncate text-xl font-extrabold tracking-normal text-zinc-950 sm:block">Six Videos</span>
                </a>

                <form class="col-span-2 row-start-2 flex h-11 min-w-0 overflow-hidden rounded-full border border-zinc-200 bg-white shadow-sm shadow-zinc-200/50 transition focus-within:border-green-500 focus-within:ring-4 focus-within:ring-green-100 lg:col-span-1 lg:row-auto" action="#" role="search">
                    <input type="search" placeholder="Cari video lainnya" aria-label="Cari video" class="min-w-0 flex-1 border-0 bg-transparent px-5 text-sm text-zinc-900 outline-none placeholder:text-zinc-400">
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
                    <div x-cloak x-show="notificationOpen" x-transition.opacity.scale.origin.top.right class="absolute right-10 top-12 w-72 rounded-lg border border-zinc-200 bg-white p-3 shadow-xl shadow-zinc-900/10">
                        <p class="text-sm font-bold text-zinc-950">Notifikasi terbaru</p>
                        <p class="mt-1 text-sm text-zinc-500">Video baru dari channel yang Anda ikuti sudah tersedia.</p>
                    </div>
                    <a href="{{ route('login') }}" class="hidden h-10 items-center rounded-full px-3 text-sm font-extrabold text-zinc-700 transition hover:bg-zinc-100 hover:text-green-800 sm:inline-flex">Login</a>
                    <a href="{{ route('register') }}" class="grid size-10 place-items-center rounded-full bg-green-100 text-sm font-extrabold text-green-800 ring-1 ring-green-200 sm:w-auto sm:px-4">Daftar</a>
                </div>
            </div>
        </header>

        <main class="mx-auto grid max-w-[1720px] gap-6 px-3 py-4 sm:px-5 lg:grid-cols-[minmax(0,1fr)_390px] lg:px-7 lg:py-6 2xl:grid-cols-[minmax(0,1fr)_430px]">
            <section class="min-w-0">
                <div class="overflow-hidden rounded-lg bg-zinc-950 shadow-xl shadow-zinc-950/10">
                    <div class="relative aspect-video bg-zinc-950">
                        <img src="https://picsum.photos/seed/{{ $video['seed'] }}/1280/720" alt="" class="absolute inset-0 size-full object-cover opacity-95">
                        <div class="absolute inset-0 bg-gradient-to-b from-black/5 via-transparent to-black/45"></div>
                        <button type="button" class="absolute left-1/2 top-1/2 grid size-20 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full bg-green-600 text-white shadow-2xl shadow-black/30 transition hover:scale-105 hover:bg-green-500 active:scale-95" aria-label="Putar video">
                            <svg class="ml-1 size-9" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5Z"/></svg>
                        </button>
                        <div class="absolute inset-x-4 bottom-4 flex items-center gap-3">
                            <span class="h-1.5 flex-1 overflow-hidden rounded-full bg-white/30">
                                <span class="block h-full w-[38%] rounded-full bg-green-500"></span>
                            </span>
                            <span class="rounded-md bg-zinc-950/80 px-2 py-1 text-xs font-extrabold text-white">{{ $video['duration'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h1 class="text-2xl font-extrabold leading-tight tracking-normal text-zinc-950 lg:text-3xl">{{ $video['title'] }}</h1>
                    <p class="mt-2 text-sm font-medium text-zinc-500">{{ $video['views'] }} &middot; {{ $video['age'] }}</p>
                </div>

                <div class="mt-4 flex flex-col gap-4 rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60 xl:flex-row xl:items-center xl:justify-between">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="grid size-12 shrink-0 place-items-center rounded-full bg-green-100 text-sm font-black text-green-800 ring-1 ring-green-200">{{ $video['avatar'] }}</span>
                        <div class="min-w-0">
                            <p class="truncate font-extrabold text-zinc-950">{{ $video['channel'] }}</p>
                            <p class="text-sm text-zinc-500">{{ $video['subscribers'] }}</p>
                        </div>
                        <button
                            type="button"
                            class="ml-auto rounded-full px-4 py-2 text-sm font-extrabold transition active:scale-95 xl:ml-3"
                            :class="subscribed ? 'bg-zinc-100 text-zinc-800 hover:bg-zinc-200' : 'bg-green-600 text-white shadow-lg shadow-green-600/20 hover:bg-green-700'"
                            @click="subscribed = !subscribed"
                            x-text="subscribed ? 'Subscribed' : 'Subscribe'"
                        ></button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" class="inline-flex h-10 items-center gap-2 rounded-full border border-zinc-200 bg-zinc-50 px-4 text-sm font-bold text-zinc-800 transition hover:bg-green-50 hover:text-green-800 active:scale-95" :class="liked && 'border-green-200 bg-green-50 text-green-800'" @click="liked = !liked">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M7 22V10M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2h0a3.13 3.13 0 0 1 3 3.88Z" stroke-width="2" stroke-linejoin="round"/></svg>
                            <span>12 rb</span>
                        </button>
                        <button type="button" class="inline-flex h-10 items-center gap-2 rounded-full border border-zinc-200 bg-zinc-50 px-4 text-sm font-bold text-zinc-800 transition hover:bg-zinc-100 active:scale-95">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M10 15 5 20V4h14v16l-5-5h-4Z" stroke-width="2" stroke-linejoin="round"/></svg>
                            Bagikan
                        </button>
                        <button type="button" class="inline-flex h-10 items-center gap-2 rounded-full border border-zinc-200 bg-zinc-50 px-4 text-sm font-bold text-zinc-800 transition hover:bg-green-50 hover:text-green-800 active:scale-95" :class="saved && 'border-green-200 bg-green-50 text-green-800'" @click="saved = !saved">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M5 5h14v16l-7-4-7 4V5Z" stroke-width="2" stroke-linejoin="round"/></svg>
                            Simpan
                        </button>
                    </div>
                </div>

                <div class="mt-4 rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60">
                    <p class="text-sm font-bold text-zinc-950">{{ $video['views'] }} &middot; {{ $video['age'] }}</p>
                    <p class="mt-2 text-sm leading-6 text-zinc-700">
                        Di video ini kita membahas proses produksi konten dari perencanaan, setup kamera, audio, editing,
                        sampai publikasi. Tampilan ini masih memakai data contoh dan siap disambungkan ke model video nanti.
                    </p>
                    <div x-cloak x-show="showDescription" x-transition class="mt-3 space-y-2 text-sm leading-6 text-zinc-600">
                        <p>#SixVideos #Kreator #PlatformVideo</p>
                        <p>Chapter: 00:00 Intro, 03:20 Setup, 12:45 Produksi, 28:10 Publishing, 40:00 Q&A.</p>
                    </div>
                    <button type="button" class="mt-3 text-sm font-extrabold text-green-700 hover:text-green-800" @click="showDescription = !showDescription" x-text="showDescription ? 'Tampilkan lebih sedikit' : 'Tampilkan selengkapnya'"></button>
                </div>

                <section class="mt-6 rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60" aria-labelledby="comments-title">
                    <div class="flex items-center justify-between gap-4">
                        <h2 id="comments-title" class="text-lg font-extrabold tracking-normal text-zinc-950">Komentar</h2>
                        <span class="text-sm font-bold text-zinc-500">246 komentar</span>
                    </div>
                    <div class="mt-4 flex gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-green-100 text-xs font-black text-green-800">SV</span>
                        <input type="text" placeholder="Tambahkan komentar..." class="h-11 min-w-0 flex-1 rounded-full border border-zinc-200 bg-zinc-50 px-4 text-sm outline-none transition focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-100">
                    </div>
                    <div class="mt-5 grid gap-4">
                        @foreach ([['AR', 'Ari Ramadhan', 'Layout detailnya enak dibaca, terutama bagian rekomendasi samping.'], ['MP', 'Maya Putri', 'Menunggu versi upload video dan halaman channel.']] as $comment)
                            <article class="flex gap-3">
                                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-zinc-100 text-xs font-black text-zinc-700">{{ $comment[0] }}</span>
                                <div>
                                    <p class="text-sm font-extrabold text-zinc-950">{{ $comment[1] }}</p>
                                    <p class="mt-1 text-sm leading-6 text-zinc-600">{{ $comment[2] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            </section>

            <aside class="min-w-0 lg:sticky lg:top-24 lg:self-start" aria-label="Video rekomendasi">
                <div class="mb-3 flex gap-2 overflow-x-auto">
                    @foreach (['Semua', 'Terkait', 'Terbaru', 'Dari channel ini'] as $filter)
                        <button type="button" class="shrink-0 rounded-full border border-zinc-200 bg-white px-4 py-2 text-sm font-bold text-zinc-700 transition first:border-green-600 first:bg-green-600 first:text-white hover:border-green-200 hover:bg-green-50 hover:text-green-800">{{ $filter }}</button>
                    @endforeach
                </div>

                <div class="grid gap-3">
                    @foreach ($recommended as $item)
                        <a href="{{ route('videos.show', $item['seed']) }}" class="group grid grid-cols-[156px_minmax(0,1fr)] gap-3 rounded-lg p-1 transition hover:bg-white hover:shadow-sm hover:shadow-zinc-200/70 sm:grid-cols-[180px_minmax(0,1fr)] lg:grid-cols-[154px_minmax(0,1fr)] 2xl:grid-cols-[176px_minmax(0,1fr)]">
                            <span class="relative aspect-video overflow-hidden rounded-lg bg-green-100">
                                <img src="https://picsum.photos/seed/{{ $item['seed'] }}/360/204" alt="" class="size-full object-cover transition duration-300 group-hover:scale-105">
                                <span class="absolute bottom-2 right-2 rounded-md bg-zinc-950/90 px-1.5 py-0.5 text-xs font-extrabold text-white">{{ $item['duration'] }}</span>
                            </span>
                            <span class="min-w-0">
                                <span class="line-clamp-2 text-sm font-bold leading-snug text-zinc-950 group-hover:text-green-700">{{ $item['title'] }}</span>
                                <span class="mt-1 block text-xs leading-5 text-zinc-500">{{ $item['channel'] }}</span>
                                <span class="block text-xs leading-5 text-zinc-500">{{ $item['views'] }} &middot; {{ $item['age'] }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </aside>
        </main>
    </div>
</body>
</html>
