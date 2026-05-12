<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shorts - {{ config('app.name', 'Six Videos') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 font-sans text-zinc-950 antialiased">
    @php
        $shorts = [
            ['seed' => 'six-short-1', 'title' => 'Setup lighting 30 detik untuk meja kerja', 'channel' => 'Studio Hijau', 'avatar' => 'SH', 'likes' => '42 rb', 'comments' => '1.204', 'shares' => '782', 'views' => '310 rb'],
            ['seed' => 'six-short-2', 'title' => 'Shortcut editing yang paling sering dipakai kreator', 'channel' => 'Editor Lab', 'avatar' => 'EL', 'likes' => '18 rb', 'comments' => '642', 'shares' => '311', 'views' => '154 rb'],
            ['seed' => 'six-short-3', 'title' => 'Hook pembuka video yang tidak terasa memaksa', 'channel' => 'Creator Notes', 'avatar' => 'CN', 'likes' => '27 rb', 'comments' => '819', 'shares' => '455', 'views' => '221 rb'],
            ['seed' => 'six-short-4', 'title' => 'Cek audio sebelum rekam dalam 10 detik', 'channel' => 'Sound Desk', 'avatar' => 'SD', 'likes' => '33 rb', 'comments' => '978', 'shares' => '620', 'views' => '286 rb'],
            ['seed' => 'six-short-5', 'title' => 'Ide thumbnail hijau yang tetap mudah dibaca', 'channel' => 'UX Studio', 'avatar' => 'UX', 'likes' => '15 rb', 'comments' => '390', 'shares' => '205', 'views' => '99 rb'],
        ];
        $topics = ['Untuk Anda', 'Trending', 'Coding', 'Creator Tips', 'Audio', 'Editing'];
    @endphp

    <div
        x-data="{
            activeIndex: 0,
            activeTopic: 'Untuk Anda',
            liked: {},
            saved: {},
            muted: false,
            sidebarOpen: false,
            shorts: @js($shorts),
            next() { this.activeIndex = (this.activeIndex + 1) % this.shorts.length },
            prev() { this.activeIndex = this.activeIndex === 0 ? this.shorts.length - 1 : this.activeIndex - 1 }
        }"
        @keydown.window.arrow-down.prevent="next()"
        @keydown.window.arrow-up.prevent="prev()"
        class="min-h-screen bg-[linear-gradient(180deg,#ffffff_0%,#f6fbf7_48%,#f4f7f5_100%)]"
    >
        <header class="sticky top-0 z-40 border-b border-zinc-200/80 bg-white/90 shadow-sm shadow-zinc-200/40 backdrop-blur-xl">
            <div class="mx-auto grid h-auto max-w-[1720px] grid-cols-[1fr_auto] items-center gap-3 px-3 py-3 sm:px-5 lg:h-18 lg:grid-cols-[260px_minmax(280px,720px)_1fr] lg:gap-6 lg:py-0">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" class="grid size-10 shrink-0 place-items-center rounded-full border border-transparent text-zinc-800 transition hover:border-zinc-200 hover:bg-zinc-100 active:scale-95 lg:hidden" aria-label="Buka menu" @click="sidebarOpen = !sidebarOpen">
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
                    <input type="search" placeholder="Cari shorts, kreator, atau topik" aria-label="Cari shorts" class="min-w-0 flex-1 border-0 bg-transparent px-5 text-sm text-zinc-900 outline-none placeholder:text-zinc-400">
                    <button type="submit" class="grid w-14 shrink-0 place-items-center border-l border-zinc-200 bg-green-50 text-green-700 transition hover:bg-green-100" aria-label="Cari">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2.2"/><path d="m20 20-3.5-3.5" stroke-width="2.2" stroke-linecap="round"/></svg>
                    </button>
                </form>

                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('videos.upload') }}" class="inline-flex h-10 items-center gap-2 rounded-full bg-green-600 px-4 text-sm font-bold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 active:scale-95">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 5v14M5 12h14" stroke-width="2.2" stroke-linecap="round"/></svg>
                        <span class="hidden sm:inline">Upload</span>
                    </a>
                    <a href="{{ route('creator.studio') }}" class="hidden h-10 items-center rounded-full px-3 text-sm font-extrabold text-zinc-700 transition hover:bg-zinc-100 hover:text-green-800 xl:inline-flex">Studio</a>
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
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="{{ url('/') }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                        Beranda
                    </a>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg bg-green-50 px-3 text-sm font-bold text-green-800 transition hover:bg-green-100" href="{{ route('videos.shorts') }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m10 8 6 4-6 4V8Z" stroke-width="2.2" stroke-linejoin="round"/><rect x="3" y="5" width="18" height="14" rx="3" stroke-width="2.2"/></svg>
                        Shorts
                    </a>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="#">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 6h16M4 12h16M4 18h16" stroke-width="2.2" stroke-linecap="round"/></svg>
                        Subscription
                    </a>
                    <div class="my-3 h-px bg-zinc-200"></div>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="{{ route('creator.studio') }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 13h6V4H4v9Zm10 7h6V4h-6v16ZM4 20h6v-5H4v5Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                        Creator Studio
                    </a>
                </nav>

                <div class="mt-5 rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60">
                    <p class="text-sm font-extrabold text-zinc-950">Shorts aktif</p>
                    <p class="mt-1 text-sm leading-6 text-zinc-500" x-text="shorts[activeIndex].title"></p>
                </div>
            </aside>

            <main class="min-w-0">
                <div class="mb-4 flex gap-2 overflow-x-auto">
                    @foreach ($topics as $topic)
                        <button
                            type="button"
                            class="shrink-0 rounded-full border px-4 py-2 text-sm font-bold transition active:scale-95"
                            :class="activeTopic === '{{ $topic }}' ? 'border-green-600 bg-green-600 text-white shadow-lg shadow-green-600/20' : 'border-zinc-200 bg-white text-zinc-700 hover:border-green-200 hover:bg-green-50 hover:text-green-800'"
                            @click="activeTopic = '{{ $topic }}'"
                        >
                            {{ $topic }}
                        </button>
                    @endforeach
                </div>

                <section class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
                    <div class="flex min-h-[calc(100vh-10rem)] items-center justify-center">
                        <div class="relative grid grid-cols-[minmax(0,430px)_64px] gap-3 sm:grid-cols-[minmax(0,460px)_76px]">
                            <article class="relative aspect-[9/16] max-h-[760px] min-h-[560px] overflow-hidden rounded-lg bg-zinc-950 shadow-2xl shadow-zinc-950/20">
                                <template x-for="(short, index) in shorts" :key="short.seed">
                                    <div x-show="activeIndex === index" x-transition.opacity class="absolute inset-0">
                                        <img :src="`https://picsum.photos/seed/${short.seed}/720/1280`" alt="" class="absolute inset-0 size-full object-cover">
                                        <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-black/72"></div>
                                        <button type="button" class="absolute left-1/2 top-1/2 grid size-16 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full bg-white/18 text-white backdrop-blur transition hover:scale-105 hover:bg-green-600" aria-label="Putar short">
                                            <svg class="ml-1 size-8" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5Z"/></svg>
                                        </button>
                                        <button type="button" class="absolute right-4 top-4 grid size-10 place-items-center rounded-full bg-black/35 text-white backdrop-blur transition hover:bg-black/50" @click="muted = !muted" :aria-label="muted ? 'Nyalakan audio' : 'Matikan audio'">
                                            <svg x-show="!muted" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M11 5 6 9H3v6h3l5 4V5ZM15 9.5a4 4 0 0 1 0 5M18 7a8 8 0 0 1 0 10" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <svg x-cloak x-show="muted" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M11 5 6 9H3v6h3l5 4V5ZM16 10l5 5M21 10l-5 5" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </button>
                                        <div class="absolute inset-x-4 bottom-4 text-white">
                                            <div class="mb-3 flex items-center gap-2">
                                                <span class="grid size-9 place-items-center rounded-full bg-green-100 text-xs font-black text-green-800" x-text="short.avatar"></span>
                                                <span class="text-sm font-extrabold" x-text="short.channel"></span>
                                                <button type="button" class="rounded-full bg-green-600 px-3 py-1 text-xs font-extrabold transition hover:bg-green-500">Follow</button>
                                            </div>
                                            <h1 class="text-lg font-extrabold leading-snug tracking-normal" x-text="short.title"></h1>
                                            <p class="mt-2 text-sm text-white/75"><span x-text="short.views"></span> views &middot; <span x-text="activeTopic"></span></p>
                                        </div>
                                    </div>
                                </template>
                            </article>

                            <div class="flex flex-col justify-end gap-3 pb-2">
                                <button type="button" class="grid size-12 place-items-center rounded-full border border-zinc-200 bg-white text-zinc-800 shadow-sm transition hover:bg-green-50 hover:text-green-700 active:scale-95" @click="prev()" aria-label="Short sebelumnya">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m18 15-6-6-6 6" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                <button type="button" class="grid size-12 place-items-center rounded-full border border-zinc-200 bg-white text-zinc-800 shadow-sm transition hover:bg-green-50 hover:text-green-700 active:scale-95" @click="next()" aria-label="Short berikutnya">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m6 9 6 6 6-6" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                <button type="button" class="grid size-12 place-items-center rounded-full border border-zinc-200 bg-white text-zinc-800 shadow-sm transition hover:bg-green-50 hover:text-green-700 active:scale-95" :class="liked[activeIndex] && 'bg-green-50 text-green-700 border-green-200'" @click="liked[activeIndex] = !liked[activeIndex]" aria-label="Sukai short">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M7 22V10M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2h0a3.13 3.13 0 0 1 3 3.88Z" stroke-width="2" stroke-linejoin="round"/></svg>
                                    <span class="mt-1 text-[11px] font-extrabold" x-text="shorts[activeIndex].likes"></span>
                                </button>
                                <button type="button" class="grid size-12 place-items-center rounded-full border border-zinc-200 bg-white text-zinc-800 shadow-sm transition hover:bg-green-50 hover:text-green-700 active:scale-95" aria-label="Komentar">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 12a8 8 0 0 1-8 8H7l-4 3v-6a8 8 0 1 1 18-5Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                                    <span class="mt-1 text-[11px] font-extrabold" x-text="shorts[activeIndex].comments"></span>
                                </button>
                                <button type="button" class="grid size-12 place-items-center rounded-full border border-zinc-200 bg-white text-zinc-800 shadow-sm transition hover:bg-green-50 hover:text-green-700 active:scale-95" :class="saved[activeIndex] && 'bg-green-50 text-green-700 border-green-200'" @click="saved[activeIndex] = !saved[activeIndex]" aria-label="Simpan">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M5 5h14v16l-7-4-7 4V5Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                                </button>
                                <button type="button" class="grid size-12 place-items-center rounded-full border border-zinc-200 bg-white text-zinc-800 shadow-sm transition hover:bg-green-50 hover:text-green-700 active:scale-95" aria-label="Bagikan">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 12v7a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-7M16 6l-4-4-4 4M12 2v13" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <aside class="hidden min-w-0 xl:block">
                        <div class="sticky top-24 grid gap-4">
                            <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60">
                                <h2 class="text-lg font-extrabold tracking-normal text-zinc-950">Antrian Shorts</h2>
                                <p class="mt-1 text-sm text-zinc-500">Pilih short untuk langsung diputar.</p>
                            </div>
                            <div class="grid gap-3">
                                @foreach ($shorts as $index => $short)
                                    <button type="button" class="group grid grid-cols-[86px_minmax(0,1fr)] gap-3 rounded-lg border p-2 text-left transition hover:bg-white hover:shadow-sm" :class="activeIndex === {{ $index }} ? 'border-green-500 bg-green-50 ring-4 ring-green-100' : 'border-zinc-200 bg-white'" @click="activeIndex = {{ $index }}">
                                        <span class="relative aspect-[9/16] overflow-hidden rounded-md bg-green-100">
                                            <img src="https://picsum.photos/seed/{{ $short['seed'] }}/180/320" alt="" class="size-full object-cover transition duration-300 group-hover:scale-105">
                                        </span>
                                        <span class="min-w-0 py-1">
                                            <span class="line-clamp-2 text-sm font-extrabold leading-snug text-zinc-950">{{ $short['title'] }}</span>
                                            <span class="mt-1 block text-xs leading-5 text-zinc-500">{{ $short['channel'] }}</span>
                                            <span class="block text-xs leading-5 text-zinc-500">{{ $short['views'] }} views</span>
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </aside>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
