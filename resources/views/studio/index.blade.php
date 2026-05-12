<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Creator Studio - {{ config('app.name', 'Six Videos') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 font-sans text-zinc-950 antialiased">
    @php
        $metrics = [
            ['label' => 'Total video', 'value' => '128', 'delta' => '+12 bulan ini'],
            ['label' => 'Total tayangan', 'value' => '2,8 jt', 'delta' => '+18,4%'],
            ['label' => 'Subscriber', 'value' => '418 rb', 'delta' => '+7.240'],
            ['label' => 'Watch time', 'value' => '96,5 rb jam', 'delta' => '+11,2%'],
        ];
        $videos = [
            ['seed' => 'studio-video-1', 'title' => 'Membangun studio kreator video dari nol', 'status' => 'Published', 'visibility' => 'Publik', 'views' => '128 rb', 'comments' => '246', 'likes' => '12 rb', 'date' => '12 Mei 2026', 'duration' => '46:12'],
            ['seed' => 'studio-video-2', 'title' => 'Setup lighting meja kerja yang hemat budget', 'status' => 'Published', 'visibility' => 'Publik', 'views' => '112 rb', 'comments' => '184', 'likes' => '9,8 rb', 'date' => '8 Mei 2026', 'duration' => '09:47'],
            ['seed' => 'studio-video-3', 'title' => 'Workflow editing cepat untuk konten harian', 'status' => 'Draft', 'visibility' => 'Privat', 'views' => '-', 'comments' => '-', 'likes' => '-', 'date' => 'Draft', 'duration' => '12:48'],
            ['seed' => 'studio-video-4', 'title' => 'Review kamera compact untuk vlogger', 'status' => 'Scheduled', 'visibility' => 'Terjadwal', 'views' => '-', 'comments' => '-', 'likes' => '-', 'date' => '15 Mei 2026', 'duration' => '08:21'],
            ['seed' => 'studio-video-5', 'title' => 'Tips upload video agar kualitas tetap tajam', 'status' => 'Published', 'visibility' => 'Tidak publik', 'views' => '89 rb', 'comments' => '121', 'likes' => '7,1 rb', 'date' => '2 Mei 2026', 'duration' => '06:54'],
        ];
        $filters = ['Semua', 'Published', 'Draft', 'Scheduled'];
    @endphp

    <div
        x-data="{
            sidebarOpen: false,
            activeFilter: 'Semua',
            selectedVideo: 'Membangun studio kreator video dari nol',
            selectedStatus: 'Published',
            bulkMode: false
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
                        <span class="hidden truncate text-xl font-extrabold tracking-normal text-zinc-950 sm:block">Six Studio</span>
                    </a>
                </div>

                <form class="col-span-2 row-start-2 flex h-11 min-w-0 overflow-hidden rounded-full border border-zinc-200 bg-white shadow-sm shadow-zinc-200/50 transition focus-within:border-green-500 focus-within:ring-4 focus-within:ring-green-100 lg:col-span-1 lg:row-auto" action="#" role="search">
                    <input type="search" placeholder="Cari video di studio" aria-label="Cari video di studio" class="min-w-0 flex-1 border-0 bg-transparent px-5 text-sm text-zinc-900 outline-none placeholder:text-zinc-400">
                    <button type="submit" class="grid w-14 shrink-0 place-items-center border-l border-zinc-200 bg-green-50 text-green-700 transition hover:bg-green-100" aria-label="Cari">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2.2"/><path d="m20 20-3.5-3.5" stroke-width="2.2" stroke-linecap="round"/></svg>
                    </button>
                </form>

                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('videos.upload') }}" class="inline-flex h-10 items-center gap-2 rounded-full bg-green-600 px-4 text-sm font-bold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 active:scale-95">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 5v14M5 12h14" stroke-width="2.2" stroke-linecap="round"/></svg>
                        <span class="hidden sm:inline">Upload</span>
                    </a>
                    <a href="{{ url('/') }}" class="hidden h-10 items-center rounded-full px-3 text-sm font-extrabold text-zinc-700 transition hover:bg-zinc-100 hover:text-green-800 sm:inline-flex">Beranda</a>
                    <span class="grid size-10 place-items-center rounded-full bg-green-100 text-sm font-extrabold text-green-800 ring-1 ring-green-200">SH</span>
                </div>
            </div>
        </header>

        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-30 bg-zinc-950/30 lg:hidden" @click="sidebarOpen = false"></div>

        <div class="mx-auto grid max-w-[1720px] grid-cols-1 gap-6 px-3 py-4 sm:px-5 lg:grid-cols-[248px_minmax(0,1fr)] lg:px-7 lg:py-6">
            <aside
                class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full overflow-y-auto border-r border-zinc-200 bg-white p-3 shadow-2xl shadow-zinc-950/10 transition duration-300 lg:sticky lg:top-24 lg:z-10 lg:h-[calc(100vh-7rem)] lg:w-auto lg:translate-x-0 lg:border-r-0 lg:bg-transparent lg:p-0 lg:shadow-none"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                aria-label="Navigasi studio"
            >
                <div class="mb-4 rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60">
                    <div class="flex items-center gap-3">
                        <span class="grid size-12 place-items-center rounded-full bg-green-100 text-sm font-black text-green-800 ring-1 ring-green-200">SH</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-extrabold text-zinc-950">Studio Hijau</p>
                            <p class="text-xs text-zinc-500">418 rb subscriber</p>
                        </div>
                    </div>
                </div>

                <nav class="grid gap-1">
                    @foreach ([
                        ['label' => 'Dashboard', 'active' => true, 'icon' => 'M4 13h6V4H4v9Zm10 7h6V4h-6v16ZM4 20h6v-5H4v5Z'],
                        ['label' => 'Konten', 'active' => false, 'icon' => 'm10 8 6 4-6 4V8ZM3 5h18v14H3V5Z'],
                        ['label' => 'Analytics', 'active' => false, 'icon' => 'M4 19V5M8 17v-6M12 17V8M16 17v-4M20 19H4'],
                        ['label' => 'Komentar', 'active' => false, 'icon' => 'M21 12a8 8 0 0 1-8 8H7l-4 3v-6a8 8 0 1 1 18-5Z'],
                        ['label' => 'Monetisasi', 'active' => false, 'icon' => 'M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6'],
                        ['label' => 'Pengaturan', 'active' => false, 'icon' => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2 3-.2-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21h-4v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.9.3l-.2.1-2-3 .1-.1A1.7 1.7 0 0 0 4.6 15 1.7 1.7 0 0 0 3.1 14H3v-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.9L4.2 7l2-3 .2.1a1.7 1.7 0 0 0 1.9.3 1.7 1.7 0 0 0 1-1.5V3h4v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.2-.1 2 3-.1.1A1.7 1.7 0 0 0 19.4 9a1.7 1.7 0 0 0 1.5 1h.1v4h-.1a1.7 1.7 0 0 0-1.5 1Z'],
                    ] as $item)
                        <a class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-bold transition {{ $item['active'] ? 'bg-green-50 text-green-800 hover:bg-green-100' : 'text-zinc-700 hover:bg-zinc-100' }}" href="#">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="{{ $item['icon'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <main class="min-w-0">
                <div class="mb-6 flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
                    <div>
                        <p class="text-sm font-extrabold uppercase text-green-700">Creator Studio</p>
                        <h1 class="mt-1 text-3xl font-black leading-tight tracking-normal text-zinc-950">Manajemen konten video</h1>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-zinc-500">Pantau performa, edit metadata, atur visibilitas, dan kelola draft video dari satu dashboard.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="h-10 rounded-full border border-zinc-200 bg-white px-4 text-sm font-bold text-zinc-700 transition hover:border-green-200 hover:bg-green-50 hover:text-green-800" @click="bulkMode = !bulkMode" x-text="bulkMode ? 'Selesai pilih' : 'Mode bulk'"></button>
                        <a href="{{ route('videos.upload') }}" class="inline-flex h-10 items-center rounded-full bg-green-600 px-5 text-sm font-extrabold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700">Upload video</a>
                    </div>
                </div>

                <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan performa">
                    @foreach ($metrics as $metric)
                        <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-200/60">
                            <p class="text-sm font-bold text-zinc-500">{{ $metric['label'] }}</p>
                            <p class="mt-2 text-3xl font-black tracking-normal text-zinc-950">{{ $metric['value'] }}</p>
                            <p class="mt-2 text-sm font-extrabold text-green-700">{{ $metric['delta'] }}</p>
                        </div>
                    @endforeach
                </section>

                <section class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
                    <div class="min-w-0 rounded-lg border border-zinc-200 bg-white shadow-sm shadow-zinc-200/60">
                        <div class="border-b border-zinc-200 p-4 sm:p-5">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                <div>
                                    <h2 class="text-xl font-extrabold tracking-normal text-zinc-950">Konten channel</h2>
                                    <p class="mt-1 text-sm text-zinc-500">Kelola video yang sudah tayang, draft, dan jadwal publikasi.</p>
                                </div>
                                <div class="flex gap-2 overflow-x-auto">
                                    @foreach ($filters as $filter)
                                        <button
                                            type="button"
                                            class="shrink-0 rounded-full border px-4 py-2 text-sm font-bold transition active:scale-95"
                                            :class="activeFilter === '{{ $filter }}' ? 'border-green-600 bg-green-600 text-white shadow-lg shadow-green-600/20' : 'border-zinc-200 bg-white text-zinc-700 hover:border-green-200 hover:bg-green-50 hover:text-green-800'"
                                            @click="activeFilter = '{{ $filter }}'"
                                        >
                                            {{ $filter }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[860px] border-separate border-spacing-0">
                                <thead>
                                    <tr class="text-left text-xs font-extrabold uppercase text-zinc-500">
                                        <th class="w-10 px-5 py-3" x-show="bulkMode" x-cloak></th>
                                        <th class="px-5 py-3">Video</th>
                                        <th class="px-5 py-3">Status</th>
                                        <th class="px-5 py-3">Visibilitas</th>
                                        <th class="px-5 py-3">Views</th>
                                        <th class="px-5 py-3">Komentar</th>
                                        <th class="px-5 py-3">Likes</th>
                                        <th class="px-5 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200">
                                    @foreach ($videos as $video)
                                        <tr
                                            x-show="activeFilter === 'Semua' || activeFilter === '{{ $video['status'] }}'"
                                            x-transition.opacity
                                            class="align-middle transition hover:bg-zinc-50"
                                        >
                                            <td class="px-5 py-4" x-show="bulkMode" x-cloak>
                                                <input type="checkbox" class="size-4 rounded border-zinc-300 text-green-600 focus:ring-green-500">
                                            </td>
                                            <td class="px-5 py-4">
                                                <button type="button" class="group grid grid-cols-[132px_minmax(0,1fr)] gap-3 text-left" @click="selectedVideo = '{{ $video['title'] }}'; selectedStatus = '{{ $video['status'] }}'">
                                                    <span class="relative aspect-video overflow-hidden rounded-lg bg-green-100">
                                                        <img src="https://picsum.photos/seed/{{ $video['seed'] }}/360/204" alt="" class="size-full object-cover transition duration-300 group-hover:scale-105">
                                                        <span class="absolute bottom-2 right-2 rounded-md bg-zinc-950/90 px-1.5 py-0.5 text-xs font-extrabold text-white">{{ $video['duration'] }}</span>
                                                    </span>
                                                    <span class="min-w-0">
                                                        <span class="line-clamp-2 text-sm font-extrabold leading-snug text-zinc-950 group-hover:text-green-700">{{ $video['title'] }}</span>
                                                        <span class="mt-1 block text-xs text-zinc-500">{{ $video['date'] }}</span>
                                                    </span>
                                                </button>
                                            </td>
                                            <td class="px-5 py-4">
                                                <span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $video['status'] === 'Published' ? 'bg-green-50 text-green-700' : ($video['status'] === 'Draft' ? 'bg-zinc-100 text-zinc-700' : 'bg-amber-50 text-amber-700') }}">{{ $video['status'] }}</span>
                                            </td>
                                            <td class="px-5 py-4 text-sm font-semibold text-zinc-700">{{ $video['visibility'] }}</td>
                                            <td class="px-5 py-4 text-sm font-semibold text-zinc-700">{{ $video['views'] }}</td>
                                            <td class="px-5 py-4 text-sm font-semibold text-zinc-700">{{ $video['comments'] }}</td>
                                            <td class="px-5 py-4 text-sm font-semibold text-zinc-700">{{ $video['likes'] }}</td>
                                            <td class="px-5 py-4 text-right">
                                                <div class="inline-flex items-center gap-1">
                                                    <button type="button" class="grid size-9 place-items-center rounded-full text-zinc-600 transition hover:bg-green-50 hover:text-green-700" aria-label="Edit video">
                                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                    </button>
                                                    <button type="button" class="grid size-9 place-items-center rounded-full text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-950" aria-label="Opsi video">
                                                        <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM12 20a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/></svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <aside class="grid content-start gap-5">
                        <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-200/60">
                            <h2 class="text-lg font-extrabold tracking-normal text-zinc-950">Panel cepat</h2>
                            <div class="mt-4 overflow-hidden rounded-lg bg-zinc-950">
                                <div class="relative aspect-video">
                                    <img src="https://picsum.photos/seed/studio-preview/640/360" alt="" class="absolute inset-0 size-full object-cover opacity-90">
                                    <div class="absolute inset-0 bg-gradient-to-b from-black/5 to-black/45"></div>
                                    <span class="absolute bottom-2 right-2 rounded-md bg-zinc-950/90 px-1.5 py-0.5 text-xs font-extrabold text-white" x-text="selectedStatus"></span>
                                </div>
                            </div>
                            <p class="mt-3 text-sm font-extrabold leading-snug text-zinc-950" x-text="selectedVideo"></p>
                            <div class="mt-4 grid grid-cols-2 gap-2">
                                <button type="button" class="h-10 rounded-full bg-green-600 px-4 text-sm font-extrabold text-white transition hover:bg-green-700">Edit</button>
                                <button type="button" class="h-10 rounded-full border border-zinc-200 bg-white px-4 text-sm font-extrabold text-zinc-700 transition hover:bg-zinc-100">Analytics</button>
                            </div>
                        </div>

                        <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-200/60">
                            <h2 class="text-lg font-extrabold tracking-normal text-zinc-950">Performa 28 hari</h2>
                            <div class="mt-5 flex h-36 items-end gap-2">
                                @foreach ([42, 58, 37, 74, 63, 86, 69, 92, 78, 100, 84, 95] as $height)
                                    <span class="flex-1 rounded-t-md bg-green-500/80" style="height: {{ $height }}%"></span>
                                @endforeach
                            </div>
                            <p class="mt-4 text-sm leading-6 text-zinc-500">Tayangan naik 18,4% dibanding periode sebelumnya. Video tutorial dan setup studio menjadi kontributor terbesar.</p>
                        </div>

                        <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-200/60">
                            <h2 class="text-lg font-extrabold tracking-normal text-zinc-950">Tugas kreator</h2>
                            <div class="mt-4 grid gap-3">
                                @foreach (['Balas 14 komentar baru', 'Lengkapi metadata 2 draft', 'Jadwalkan video minggu ini'] as $task)
                                    <label class="flex cursor-pointer items-center gap-3 rounded-lg bg-zinc-50 p-3 text-sm font-semibold text-zinc-700">
                                        <input type="checkbox" class="size-4 rounded border-zinc-300 text-green-600 focus:ring-green-500">
                                        {{ $task }}
                                    </label>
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
