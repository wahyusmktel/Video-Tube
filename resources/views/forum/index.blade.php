<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forum Diskusi - {{ config('app.name', 'Six Videos') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 font-sans text-zinc-950 antialiased">
    @php
        $categories = ['Semua', 'Kreator', 'Teknis', 'Editing', 'Monetisasi', 'Feedback', 'Komunitas'];
        $threads = [
            ['title' => 'Bagaimana workflow upload video panjang supaya tidak gagal di koneksi lambat?', 'category' => 'Teknis', 'author' => 'Rafi Studio', 'avatar' => 'RS', 'replies' => 28, 'views' => '1,8 rb', 'time' => '12 menit lalu', 'excerpt' => 'Saya sering upload file 4K ukuran besar. Apakah lebih baik split per chapter atau langsung satu file?', 'tags' => ['upload', '4k', 'stabilitas'], 'solved' => false],
            ['title' => 'Template thumbnail hijau yang CTR-nya bagus untuk channel edukasi', 'category' => 'Editing', 'author' => 'Maya Putri', 'avatar' => 'MP', 'replies' => 46, 'views' => '3,2 rb', 'time' => '38 menit lalu', 'excerpt' => 'Saya ingin tetap konsisten dengan identitas hijau, tapi teks kecil sering kurang terbaca di mobile.', 'tags' => ['thumbnail', 'desain', 'ctr'], 'solved' => true],
            ['title' => 'Strategi jadwal posting untuk channel baru: harian atau 3x seminggu?', 'category' => 'Kreator', 'author' => 'Ari Ramadhan', 'avatar' => 'AR', 'replies' => 19, 'views' => '980', 'time' => '1 jam lalu', 'excerpt' => 'Channel saya baru 400 subscriber. Saya punya stok 20 video pendek dan 6 video panjang.', 'tags' => ['growth', 'jadwal', 'channel'], 'solved' => false],
            ['title' => 'Request fitur: playlist kolaboratif untuk komunitas belajar', 'category' => 'Feedback', 'author' => 'Nadia Code', 'avatar' => 'NC', 'replies' => 61, 'views' => '5,7 rb', 'time' => '3 jam lalu', 'excerpt' => 'Akan berguna kalau beberapa mentor bisa menyusun playlist bersama untuk satu kelas.', 'tags' => ['playlist', 'fitur', 'komunitas'], 'solved' => false],
            ['title' => 'Kapan waktu terbaik memasang mid-roll untuk video 30 menit?', 'category' => 'Monetisasi', 'author' => 'Dimas Tech', 'avatar' => 'DT', 'replies' => 34, 'views' => '2,1 rb', 'time' => '5 jam lalu', 'excerpt' => 'Saya ingin tetap monetisasi, tapi tidak ingin mengganggu flow tutorial teknis.', 'tags' => ['ads', 'monetisasi', 'retensi'], 'solved' => true],
        ];
        $popularTags = ['upload', 'thumbnail', 'shorts', 'analytics', 'audio', 'komunitas', 'monetisasi', 'laravel'];
    @endphp

    <div
        x-data="{
            sidebarOpen: false,
            activeCategory: 'Semua',
            selectedThread: @js($threads[0]),
            composerOpen: false,
            sort: 'Terbaru'
        }"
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
                        <span class="hidden truncate text-xl font-extrabold tracking-normal text-zinc-950 sm:block">Six Forum</span>
                    </a>
                </div>

                <form class="col-span-2 row-start-2 flex h-11 min-w-0 overflow-hidden rounded-full border border-zinc-200 bg-white shadow-sm shadow-zinc-200/50 transition focus-within:border-green-500 focus-within:ring-4 focus-within:ring-green-100 lg:col-span-1 lg:row-auto" action="#" role="search">
                    <input type="search" placeholder="Cari diskusi, tag, atau kreator" aria-label="Cari forum" class="min-w-0 flex-1 border-0 bg-transparent px-5 text-sm text-zinc-900 outline-none placeholder:text-zinc-400">
                    <button type="submit" class="grid w-14 shrink-0 place-items-center border-l border-zinc-200 bg-green-50 text-green-700 transition hover:bg-green-100" aria-label="Cari">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2.2"/><path d="m20 20-3.5-3.5" stroke-width="2.2" stroke-linecap="round"/></svg>
                    </button>
                </form>

                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('videos.upload') }}" class="inline-flex h-10 items-center gap-2 rounded-full bg-green-600 px-4 text-sm font-bold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 active:scale-95">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 5v14M5 12h14" stroke-width="2.2" stroke-linecap="round"/></svg>
                        <span class="hidden sm:inline">Upload</span>
                    </a>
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
                aria-label="Navigasi forum"
            >
                <nav class="grid gap-1">
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="{{ url('/') }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                        Beranda
                    </a>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="{{ route('videos.shorts') }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m10 8 6 4-6 4V8Z" stroke-width="2.2" stroke-linejoin="round"/><rect x="3" y="5" width="18" height="14" rx="3" stroke-width="2.2"/></svg>
                        Shorts
                    </a>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg bg-green-50 px-3 text-sm font-bold text-green-800 transition hover:bg-green-100" href="{{ route('forum.index') }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 12a8 8 0 0 1-8 8H7l-4 3v-6a8 8 0 1 1 18-5Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                        Forum
                    </a>
                    <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100" href="{{ route('creator.studio') }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 13h6V4H4v9Zm10 7h6V4h-6v16ZM4 20h6v-5H4v5Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                        Creator Studio
                    </a>
                </nav>

                <div class="mt-5 rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60">
                    <p class="text-sm font-extrabold text-zinc-950">Kategori</p>
                    <div class="mt-3 grid gap-1">
                        @foreach ($categories as $category)
                            <button type="button" class="flex items-center justify-between rounded-lg px-3 py-2 text-left text-sm font-bold transition" :class="activeCategory === '{{ $category }}' ? 'bg-green-50 text-green-800' : 'text-zinc-700 hover:bg-zinc-100'" @click="activeCategory = '{{ $category }}'">
                                <span>{{ $category }}</span>
                                <span class="text-xs text-zinc-400">{{ $loop->index * 7 + 12 }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </aside>

            <main class="min-w-0">
                <section class="mb-6 rounded-lg border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-200/60 lg:p-6">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
                        <div>
                            <p class="text-sm font-extrabold uppercase text-green-700">Forum Komunitas</p>
                            <h1 class="mt-1 text-3xl font-black leading-tight tracking-normal text-zinc-950">Diskusi kreator dan penonton</h1>
                            <p class="mt-2 max-w-2xl text-sm leading-6 text-zinc-500">Tanyakan masalah upload, bagikan workflow produksi, minta feedback thumbnail, atau diskusikan fitur Six Videos.</p>
                        </div>
                        <button type="button" class="inline-flex h-11 w-fit items-center rounded-full bg-green-600 px-5 text-sm font-extrabold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 active:scale-[0.99]" @click="composerOpen = !composerOpen">
                            Buat diskusi
                        </button>
                    </div>

                    <div x-cloak x-show="composerOpen" x-transition class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4">
                        <div class="grid gap-3">
                            <input type="text" placeholder="Judul diskusi" class="h-12 rounded-lg border border-green-200 bg-white px-4 text-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                            <textarea rows="4" placeholder="Tulis pertanyaan atau topik yang ingin dibahas..." class="resize-none rounded-lg border border-green-200 bg-white p-4 text-sm leading-6 outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100"></textarea>
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <select class="h-10 rounded-full border border-green-200 bg-white px-4 text-sm font-bold text-zinc-700 outline-none focus:border-green-500 focus:ring-4 focus:ring-green-100">
                                    @foreach ($categories as $category)
                                        @if ($category !== 'Semua')
                                            <option>{{ $category }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <button type="button" class="h-10 rounded-full bg-green-600 px-5 text-sm font-extrabold text-white transition hover:bg-green-700">Publikasikan</button>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
                    <section class="min-w-0">
                        <div class="mb-4 flex flex-col gap-3 rounded-lg border border-zinc-200 bg-white p-3 shadow-sm shadow-zinc-200/60 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex gap-2 overflow-x-auto">
                                @foreach (['Terbaru', 'Populer', 'Belum dijawab', 'Terpecahkan'] as $sort)
                                    <button type="button" class="shrink-0 rounded-full border px-4 py-2 text-sm font-bold transition" :class="sort === '{{ $sort }}' ? 'border-green-600 bg-green-600 text-white' : 'border-zinc-200 bg-white text-zinc-700 hover:border-green-200 hover:bg-green-50 hover:text-green-800'" @click="sort = '{{ $sort }}'">{{ $sort }}</button>
                                @endforeach
                            </div>
                            <p class="px-2 text-sm font-bold text-zinc-500">Filter: <span class="text-green-700" x-text="activeCategory"></span></p>
                        </div>

                        <div class="grid gap-3">
                            @foreach ($threads as $thread)
                                <article
                                    x-show="activeCategory === 'Semua' || activeCategory === '{{ $thread['category'] }}'"
                                    x-transition.opacity
                                    class="group rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60 transition hover:border-green-200 hover:shadow-md hover:shadow-zinc-200/80"
                                >
                                    <button type="button" class="grid w-full gap-4 text-left lg:grid-cols-[minmax(0,1fr)_150px]" @click="selectedThread = @js($thread)">
                                        <span class="min-w-0">
                                            <span class="mb-3 flex flex-wrap items-center gap-2">
                                                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-extrabold text-green-700">{{ $thread['category'] }}</span>
                                                @if ($thread['solved'])
                                                    <span class="rounded-full bg-zinc-100 px-3 py-1 text-xs font-extrabold text-zinc-700">Terpecahkan</span>
                                                @endif
                                                <span class="text-xs font-bold text-zinc-400">{{ $thread['time'] }}</span>
                                            </span>
                                            <h2 class="text-lg font-extrabold leading-snug tracking-normal text-zinc-950 group-hover:text-green-700">{{ $thread['title'] }}</h2>
                                            <p class="mt-2 line-clamp-2 text-sm leading-6 text-zinc-500">{{ $thread['excerpt'] }}</p>
                                            <span class="mt-3 flex flex-wrap gap-2">
                                                @foreach ($thread['tags'] as $tag)
                                                    <span class="rounded-full bg-zinc-100 px-2.5 py-1 text-xs font-bold text-zinc-600">#{{ $tag }}</span>
                                                @endforeach
                                            </span>
                                        </span>
                                        <span class="grid content-between gap-3 lg:justify-items-end">
                                            <span class="flex items-center gap-2 lg:justify-end">
                                                <span class="grid size-9 place-items-center rounded-full bg-green-100 text-xs font-black text-green-800">{{ $thread['avatar'] }}</span>
                                                <span class="text-sm font-bold text-zinc-700">{{ $thread['author'] }}</span>
                                            </span>
                                            <span class="grid grid-cols-2 gap-2 text-center">
                                                <span class="rounded-lg bg-zinc-50 px-3 py-2">
                                                    <span class="block text-sm font-black text-zinc-950">{{ $thread['replies'] }}</span>
                                                    <span class="text-xs text-zinc-500">balasan</span>
                                                </span>
                                                <span class="rounded-lg bg-zinc-50 px-3 py-2">
                                                    <span class="block text-sm font-black text-zinc-950">{{ $thread['views'] }}</span>
                                                    <span class="text-xs text-zinc-500">views</span>
                                                </span>
                                            </span>
                                        </span>
                                    </button>
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <aside class="grid content-start gap-5">
                        <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-200/60">
                            <h2 class="text-lg font-extrabold tracking-normal text-zinc-950">Thread terpilih</h2>
                            <p class="mt-3 text-sm font-extrabold leading-snug text-zinc-950" x-text="selectedThread.title"></p>
                            <p class="mt-2 text-sm leading-6 text-zinc-500" x-text="selectedThread.excerpt"></p>
                            <div class="mt-4 flex items-center justify-between rounded-lg bg-zinc-50 p-3">
                                <span class="text-sm font-bold text-zinc-600">Balasan</span>
                                <span class="text-sm font-black text-green-700" x-text="selectedThread.replies"></span>
                            </div>
                            <button type="button" class="mt-4 h-10 w-full rounded-full bg-green-600 px-4 text-sm font-extrabold text-white transition hover:bg-green-700">Balas diskusi</button>
                        </div>

                        <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-200/60">
                            <h2 class="text-lg font-extrabold tracking-normal text-zinc-950">Tag populer</h2>
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($popularTags as $tag)
                                    <button type="button" class="rounded-full border border-zinc-200 bg-white px-3 py-1.5 text-sm font-bold text-zinc-700 transition hover:border-green-200 hover:bg-green-50 hover:text-green-800">#{{ $tag }}</button>
                                @endforeach
                            </div>
                        </div>

                        <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-200/60">
                            <h2 class="text-lg font-extrabold tracking-normal text-zinc-950">Anggota aktif</h2>
                            <div class="mt-4 grid gap-3">
                                @foreach ([['SH', 'Studio Hijau', 'Kreator'], ['EL', 'Editor Lab', 'Moderator'], ['CN', 'Code Nusantara', 'Mentor']] as $member)
                                    <div class="flex items-center gap-3">
                                        <span class="grid size-10 place-items-center rounded-full bg-green-100 text-xs font-black text-green-800">{{ $member[0] }}</span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-sm font-extrabold text-zinc-950">{{ $member[1] }}</span>
                                            <span class="text-xs text-zinc-500">{{ $member[2] }}</span>
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </aside>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
