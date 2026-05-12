<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name', 'Six Videos') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 font-sans text-zinc-950 antialiased">
    <main
        x-data="{ showPassword: false, remember: true }"
        class="grid min-h-screen bg-[linear-gradient(135deg,#ffffff_0%,#f5fbf6_52%,#edf8f0_100%)] lg:grid-cols-[minmax(0,0.92fr)_minmax(520px,1.08fr)]"
    >
        <section class="hidden min-h-screen border-r border-zinc-200/80 bg-white/75 px-10 py-9 lg:flex lg:flex-col">
            <a href="{{ url('/') }}" class="flex w-fit items-center gap-3">
                <span class="grid h-9 w-12 place-items-center rounded-lg bg-green-600 text-white shadow-lg shadow-green-600/20">
                    <svg class="ml-0.5 size-6" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10-6.5-10-6.5Z"/></svg>
                </span>
                <span class="text-xl font-extrabold tracking-normal">Six Videos</span>
            </a>

            <div class="my-auto max-w-xl">
                <p class="text-sm font-extrabold uppercase text-green-700">Selamat datang kembali</p>
                <h1 class="mt-3 text-5xl font-black leading-tight tracking-normal text-zinc-950">Masuk dan lanjutkan tontonan Anda.</h1>
                <p class="mt-5 text-base leading-7 text-zinc-600">Akses histori tontonan, playlist tersimpan, subscription, dan tools kreator dalam satu akun Six Videos.</p>

                <div class="mt-8 grid gap-3">
                    @foreach ([
                        'Sinkronisasi riwayat dan video tersimpan',
                        'Upload video langsung dari Creator Studio',
                        'Notifikasi channel favorit secara personal',
                    ] as $item)
                        <div class="flex items-center gap-3 rounded-lg border border-zinc-200 bg-white p-4 shadow-sm shadow-zinc-200/60">
                            <span class="grid size-8 shrink-0 place-items-center rounded-full bg-green-100 text-green-700">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m5 12 4 4L19 6" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <span class="text-sm font-bold text-zinc-800">{{ $item }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="flex min-h-screen items-center justify-center px-4 py-8 sm:px-6 lg:px-12">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center justify-between lg:hidden">
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                        <span class="grid h-8 w-11 place-items-center rounded-lg bg-green-600 text-white shadow-lg shadow-green-600/20">
                            <svg class="ml-0.5 size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10-6.5-10-6.5Z"/></svg>
                        </span>
                        <span class="text-xl font-extrabold tracking-normal">Six Videos</span>
                    </a>
                </div>

                <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-xl shadow-zinc-200/70 sm:p-7">
                    <div>
                        <p class="text-sm font-extrabold uppercase text-green-700">Login</p>
                        <h1 class="mt-2 text-3xl font-black leading-tight tracking-normal text-zinc-950">Masuk ke akun Anda</h1>
                        <p class="mt-2 text-sm leading-6 text-zinc-500">Gunakan email dan password yang sudah terdaftar.</p>
                    </div>

                    <form action="#" method="POST" class="mt-6 grid gap-4">
                        @csrf
                        <label class="grid gap-2">
                            <span class="text-sm font-bold text-zinc-800">Email</span>
                            <input type="email" name="email" placeholder="nama@email.com" autocomplete="email" class="h-12 rounded-lg border border-zinc-200 bg-white px-4 text-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                        </label>

                        <label class="grid gap-2">
                            <span class="text-sm font-bold text-zinc-800">Password</span>
                            <span class="flex h-12 overflow-hidden rounded-lg border border-zinc-200 bg-white transition focus-within:border-green-500 focus-within:ring-4 focus-within:ring-green-100">
                                <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Masukkan password" autocomplete="current-password" class="min-w-0 flex-1 border-0 bg-transparent px-4 text-sm outline-none">
                                <button type="button" class="grid w-12 place-items-center text-zinc-500 transition hover:bg-zinc-100 hover:text-green-700" @click="showPassword = !showPassword" aria-label="Tampilkan password">
                                    <svg x-show="!showPassword" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke-width="2"/></svg>
                                    <svg x-cloak x-show="showPassword" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m3 3 18 18M10.6 10.6A2 2 0 0 0 12 14a2 2 0 0 0 1.4-.6M8.4 5.4A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a18 18 0 0 1-3.1 3.9M6.1 6.7C3.4 8.6 2 12 2 12s3.5 7 10 7a10.8 10.8 0 0 0 4.2-.8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                            </span>
                        </label>

                        <div class="flex items-center justify-between gap-4">
                            <label class="flex cursor-pointer items-center gap-2 text-sm font-bold text-zinc-700">
                                <input type="checkbox" x-model="remember" class="size-4 rounded border-zinc-300 text-green-600 focus:ring-green-500">
                                Ingat saya
                            </label>
                            <a href="#" class="text-sm font-extrabold text-green-700 hover:text-green-800">Lupa password?</a>
                        </div>

                        <button type="submit" class="mt-2 h-12 rounded-full bg-green-600 px-5 text-sm font-extrabold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 active:scale-[0.99]">Masuk</button>
                    </form>

                    <div class="mt-6 rounded-lg border border-zinc-200 bg-zinc-50 p-4 text-center">
                        <p class="text-sm text-zinc-600">Belum punya akun? <a href="{{ route('register') }}" class="font-extrabold text-green-700 hover:text-green-800">Daftar sebagai anggota baru</a></p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
