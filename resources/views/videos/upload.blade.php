<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upload Video - {{ config('app.name', 'Six Videos') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 font-sans text-zinc-950 antialiased">
    <div
        x-data="{
            step: 1,
            fileName: '',
            fileSize: '',
            uploadProgress: 0,
            visibility: 'Publik',
            category: 'Coding',
            thumbnail: 'auto',
            simulateUpload(file) {
                if (!file) return;
                this.fileName = file.name;
                this.fileSize = (file.size / 1024 / 1024).toFixed(1) + ' MB';
                this.uploadProgress = 12;
                this.step = 2;
                const timer = setInterval(() => {
                    this.uploadProgress = Math.min(this.uploadProgress + 11, 100);
                    if (this.uploadProgress >= 100) clearInterval(timer);
                }, 260);
            }
        }"
        class="min-h-screen bg-[linear-gradient(180deg,#ffffff_0%,#f6fbf7_48%,#f4f7f5_100%)]"
    >
        <header class="sticky top-0 z-40 border-b border-zinc-200/80 bg-white/90 shadow-sm shadow-zinc-200/40 backdrop-blur-xl">
            <div class="mx-auto grid h-auto max-w-[1500px] grid-cols-[1fr_auto] items-center gap-3 px-3 py-3 sm:px-5 lg:h-18 lg:grid-cols-[260px_minmax(280px,640px)_1fr] lg:gap-6 lg:py-0">
                <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-3">
                    <span class="grid h-8 w-11 shrink-0 place-items-center rounded-lg bg-green-600 text-white shadow-lg shadow-green-600/20">
                        <svg class="ml-0.5 size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10-6.5-10-6.5Z"/></svg>
                    </span>
                    <span class="hidden truncate text-xl font-extrabold tracking-normal text-zinc-950 sm:block">Six Videos</span>
                </a>

                <form class="col-span-2 row-start-2 flex h-11 min-w-0 overflow-hidden rounded-full border border-zinc-200 bg-white shadow-sm shadow-zinc-200/50 transition focus-within:border-green-500 focus-within:ring-4 focus-within:ring-green-100 lg:col-span-1 lg:row-auto" action="#" role="search">
                    <input type="search" placeholder="Cari video, kreator, atau topik" aria-label="Cari video" class="min-w-0 flex-1 border-0 bg-transparent px-5 text-sm text-zinc-900 outline-none placeholder:text-zinc-400">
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

        <main class="mx-auto max-w-[1500px] px-3 py-5 sm:px-5 lg:px-7 lg:py-7">
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-extrabold uppercase text-green-700">Creator Studio</p>
                    <h1 class="mt-1 text-3xl font-black leading-tight tracking-normal text-zinc-950">Upload video baru</h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-zinc-500">Lengkapi file, detail video, thumbnail, dan pengaturan publikasi sebelum video masuk ke Six Videos.</p>
                </div>
                <a href="{{ url('/') }}" class="inline-flex h-10 w-fit items-center gap-2 rounded-full border border-zinc-200 bg-white px-4 text-sm font-bold text-zinc-700 transition hover:border-green-200 hover:bg-green-50 hover:text-green-800">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M19 12H5M12 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Kembali
                </a>
                <a href="{{ route('creator.studio') }}" class="inline-flex h-10 w-fit items-center gap-2 rounded-full border border-green-200 bg-green-50 px-4 text-sm font-bold text-green-800 transition hover:bg-green-100">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 13h6V4H4v9Zm10 7h6V4h-6v16ZM4 20h6v-5H4v5Z" stroke-width="2.2" stroke-linejoin="round"/></svg>
                    Buka studio
                </a>
            </div>

            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px] xl:grid-cols-[minmax(0,1fr)_420px]">
                <section class="grid gap-5">
                    <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60 sm:p-6">
                        <div class="mb-5 flex items-center justify-between gap-4">
                            <div>
                                <h2 class="text-xl font-extrabold tracking-normal text-zinc-950">File video</h2>
                                <p class="mt-1 text-sm text-zinc-500">Format MP4, MOV, atau WebM. Maksimal 8 GB.</p>
                            </div>
                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-extrabold text-green-700">Step 1</span>
                        </div>

                        <label
                            class="group grid min-h-[300px] cursor-pointer place-items-center rounded-lg border-2 border-dashed border-green-200 bg-green-50/50 p-6 text-center transition hover:border-green-500 hover:bg-green-50"
                            @dragover.prevent
                            @drop.prevent="simulateUpload($event.dataTransfer.files[0])"
                        >
                            <input type="file" class="sr-only" accept="video/mp4,video/webm,video/quicktime" @change="simulateUpload($event.target.files[0])">
                            <span class="grid justify-items-center">
                                <span class="grid size-20 place-items-center rounded-full bg-white text-green-700 shadow-lg shadow-green-600/10 ring-1 ring-green-100 transition group-hover:scale-105">
                                    <svg class="size-9" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 16V4M7 9l5-5 5 5M5 20h14" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                <span class="mt-5 text-lg font-extrabold text-zinc-950">Pilih file atau tarik ke sini</span>
                                <span class="mt-2 max-w-md text-sm leading-6 text-zinc-500">Video akan disiapkan sebagai draft. Anda masih bisa mengubah detail sebelum publikasi.</span>
                                <span class="mt-5 inline-flex h-10 items-center rounded-full bg-green-600 px-5 text-sm font-bold text-white shadow-lg shadow-green-600/20 transition group-hover:bg-green-700">Pilih video</span>
                            </span>
                        </label>

                        <div x-cloak x-show="fileName" x-transition class="mt-5 rounded-lg border border-zinc-200 bg-zinc-50 p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-extrabold text-zinc-950" x-text="fileName"></p>
                                    <p class="mt-1 text-sm text-zinc-500"><span x-text="fileSize"></span> &middot; mengunggah ke draft</p>
                                </div>
                                <span class="text-sm font-extrabold text-green-700" x-text="uploadProgress + '%'"></span>
                            </div>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-zinc-200">
                                <div class="h-full rounded-full bg-green-600 transition-all duration-300" :style="`width: ${uploadProgress}%`"></div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60 sm:p-6">
                        <div class="mb-5 flex items-center justify-between gap-4">
                            <div>
                                <h2 class="text-xl font-extrabold tracking-normal text-zinc-950">Detail video</h2>
                                <p class="mt-1 text-sm text-zinc-500">Judul dan deskripsi membantu penonton memahami isi video.</p>
                            </div>
                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-extrabold text-green-700">Step 2</span>
                        </div>

                        <div class="grid gap-4">
                            <label class="grid gap-2">
                                <span class="text-sm font-bold text-zinc-800">Judul</span>
                                <input type="text" placeholder="Contoh: Tutorial Laravel untuk aplikasi streaming video" class="h-12 rounded-lg border border-zinc-200 bg-white px-4 text-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                            </label>
                            <label class="grid gap-2">
                                <span class="text-sm font-bold text-zinc-800">Deskripsi</span>
                                <textarea rows="6" placeholder="Ceritakan isi video, chapter, dan link penting..." class="resize-none rounded-lg border border-zinc-200 bg-white p-4 text-sm leading-6 outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100"></textarea>
                            </label>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="grid gap-2">
                                    <span class="text-sm font-bold text-zinc-800">Kategori</span>
                                    <select x-model="category" class="h-12 rounded-lg border border-zinc-200 bg-white px-4 text-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                                        @foreach (['Coding', 'Musik', 'Gaming', 'Podcast', 'Belajar', 'Kuliner', 'Travel'] as $category)
                                            <option>{{ $category }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label class="grid gap-2">
                                    <span class="text-sm font-bold text-zinc-800">Tag</span>
                                    <input type="text" placeholder="laravel, video, tutorial" class="h-12 rounded-lg border border-zinc-200 bg-white px-4 text-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60 sm:p-6">
                        <div class="mb-5 flex items-center justify-between gap-4">
                            <div>
                                <h2 class="text-xl font-extrabold tracking-normal text-zinc-950">Thumbnail</h2>
                                <p class="mt-1 text-sm text-zinc-500">Pilih gambar sampul yang paling jelas untuk video Anda.</p>
                            </div>
                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-extrabold text-green-700">Step 3</span>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            @foreach (['auto' => 'six-upload-thumb-1', 'scene' => 'six-upload-thumb-2', 'custom' => 'six-upload-thumb-3'] as $key => $seed)
                                <button type="button" class="group rounded-lg border p-2 text-left transition active:scale-[0.99]" :class="thumbnail === '{{ $key }}' ? 'border-green-500 bg-green-50 ring-4 ring-green-100' : 'border-zinc-200 bg-white hover:border-green-200'" @click="thumbnail = '{{ $key }}'">
                                    <span class="relative block aspect-video overflow-hidden rounded-md bg-green-100">
                                        <img src="https://picsum.photos/seed/{{ $seed }}/420/236" alt="" class="size-full object-cover transition duration-300 group-hover:scale-105">
                                    </span>
                                    <span class="mt-2 block text-sm font-extrabold text-zinc-950">{{ ucfirst($key) }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </section>

                <aside class="grid content-start gap-5 lg:sticky lg:top-24">
                    <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60 sm:p-5">
                        <h2 class="text-lg font-extrabold tracking-normal text-zinc-950">Publikasi</h2>
                        <p class="mt-1 text-sm leading-6 text-zinc-500">Atur siapa yang bisa melihat video setelah proses unggah selesai.</p>

                        <div class="mt-4 grid gap-2">
                            @foreach (['Publik', 'Tidak publik', 'Privat'] as $option)
                                <button type="button" class="flex items-center justify-between rounded-lg border p-3 text-left transition" :class="visibility === '{{ $option }}' ? 'border-green-500 bg-green-50 ring-4 ring-green-100' : 'border-zinc-200 bg-white hover:border-green-200'" @click="visibility = '{{ $option }}'">
                                    <span>
                                        <span class="block text-sm font-extrabold text-zinc-950">{{ $option }}</span>
                                        <span class="mt-1 block text-xs text-zinc-500">
                                            @if ($option === 'Publik')
                                                Semua orang dapat menonton.
                                            @elseif ($option === 'Tidak publik')
                                                Hanya pemilik link yang dapat menonton.
                                            @else
                                                Hanya Anda yang dapat menonton.
                                            @endif
                                        </span>
                                    </span>
                                    <span class="grid size-5 place-items-center rounded-full border" :class="visibility === '{{ $option }}' ? 'border-green-600 bg-green-600' : 'border-zinc-300'">
                                        <span class="size-2 rounded-full bg-white"></span>
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60 sm:p-5">
                        <h2 class="text-lg font-extrabold tracking-normal text-zinc-950">Preview draft</h2>
                        <div class="mt-4 overflow-hidden rounded-lg bg-zinc-950">
                            <div class="relative aspect-video">
                                <img src="https://picsum.photos/seed/six-upload-preview/640/360" alt="" class="absolute inset-0 size-full object-cover opacity-90">
                                <div class="absolute inset-0 bg-gradient-to-b from-black/5 to-black/45"></div>
                                <span class="absolute bottom-2 right-2 rounded-md bg-zinc-950/90 px-1.5 py-0.5 text-xs font-extrabold text-white">Draft</span>
                            </div>
                        </div>
                        <p class="mt-3 text-sm font-extrabold text-zinc-950" x-text="fileName || 'Belum ada file dipilih'"></p>
                        <p class="mt-1 text-sm text-zinc-500">Kategori: <span x-text="category"></span> &middot; Visibilitas: <span x-text="visibility"></span></p>
                    </div>

                    <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60 sm:p-5">
                        <h2 class="text-lg font-extrabold tracking-normal text-zinc-950">Checklist</h2>
                        <div class="mt-4 grid gap-3 text-sm">
                            <div class="flex items-center gap-3 text-zinc-700">
                                <span class="grid size-6 place-items-center rounded-full bg-green-100 text-green-700">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m5 12 4 4L19 6" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                Format video valid
                            </div>
                            <div class="flex items-center gap-3 text-zinc-700">
                                <span class="grid size-6 place-items-center rounded-full bg-green-100 text-green-700">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m5 12 4 4L19 6" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                Thumbnail dipilih
                            </div>
                            <div class="flex items-center gap-3 text-zinc-700">
                                <span class="grid size-6 place-items-center rounded-full bg-zinc-100 text-zinc-500">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 8v5l3 2" stroke-width="2.2" stroke-linecap="round"/><circle cx="12" cy="12" r="9" stroke-width="2.2"/></svg>
                                </span>
                                Menunggu proses unggah
                            </div>
                        </div>

                        <div class="mt-5 grid gap-2">
                            <button type="button" class="h-11 rounded-full bg-green-600 px-5 text-sm font-extrabold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 active:scale-[0.99]">Publikasikan</button>
                            <button type="button" class="h-11 rounded-full border border-zinc-200 bg-white px-5 text-sm font-extrabold text-zinc-700 transition hover:bg-zinc-100 active:scale-[0.99]">Simpan draft</button>
                        </div>
                    </div>
                </aside>
            </div>
        </main>
    </div>
</body>
</html>
