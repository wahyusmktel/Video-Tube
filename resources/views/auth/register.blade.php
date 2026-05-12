<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - {{ config('app.name', 'Six Videos') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 font-sans text-zinc-950 antialiased">
    <main
        x-data="{
            showPassword: false,
            showConfirm: false,
            role: 'Penonton',
            agree: false
        }"
        class="grid min-h-screen bg-[linear-gradient(135deg,#ffffff_0%,#f5fbf6_52%,#edf8f0_100%)] lg:grid-cols-[minmax(520px,1.05fr)_minmax(0,0.95fr)]"
    >
        <section class="flex min-h-screen items-center justify-center px-4 py-8 sm:px-6 lg:px-12">
            <div class="w-full max-w-xl">
                <div class="mb-8 flex items-center justify-between">
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                        <span class="grid h-8 w-11 place-items-center rounded-lg bg-green-600 text-white shadow-lg shadow-green-600/20">
                            <svg class="ml-0.5 size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10-6.5-10-6.5Z"/></svg>
                        </span>
                        <span class="text-xl font-extrabold tracking-normal">Six Videos</span>
                    </a>
                    <a href="{{ route('login') }}" class="hidden rounded-full border border-zinc-200 bg-white px-4 py-2 text-sm font-bold text-zinc-700 transition hover:border-green-200 hover:bg-green-50 hover:text-green-800 sm:inline-flex">Login</a>
                </div>

                <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-xl shadow-zinc-200/70 sm:p-7">
                    <div>
                        <p class="text-sm font-extrabold uppercase text-green-700">Anggota baru</p>
                        <h1 class="mt-2 text-3xl font-black leading-tight tracking-normal text-zinc-950">Buat akun Six Videos</h1>
                        <p class="mt-2 text-sm leading-6 text-zinc-500">Daftar untuk menonton, menyimpan playlist, berlangganan channel, dan mulai mengunggah video.</p>
                    </div>

                    <form action="#" method="POST" class="mt-6 grid gap-4">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-2">
                                <span class="text-sm font-bold text-zinc-800">Nama lengkap</span>
                                <input type="text" name="name" placeholder="Nama Anda" autocomplete="name" class="h-12 rounded-lg border border-zinc-200 bg-white px-4 text-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                            </label>
                            <label class="grid gap-2">
                                <span class="text-sm font-bold text-zinc-800">Nama channel</span>
                                <input type="text" name="channel_name" placeholder="Opsional" class="h-12 rounded-lg border border-zinc-200 bg-white px-4 text-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                            </label>
                        </div>

                        <label class="grid gap-2">
                            <span class="text-sm font-bold text-zinc-800">Email</span>
                            <input type="email" name="email" placeholder="nama@email.com" autocomplete="email" class="h-12 rounded-lg border border-zinc-200 bg-white px-4 text-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                        </label>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-2">
                                <span class="text-sm font-bold text-zinc-800">Password</span>
                                <span class="flex h-12 overflow-hidden rounded-lg border border-zinc-200 bg-white transition focus-within:border-green-500 focus-within:ring-4 focus-within:ring-green-100">
                                    <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" class="min-w-0 flex-1 border-0 bg-transparent px-4 text-sm outline-none">
                                    <button type="button" class="grid w-12 place-items-center text-zinc-500 transition hover:bg-zinc-100 hover:text-green-700" @click="showPassword = !showPassword" aria-label="Tampilkan password">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke-width="2"/></svg>
                                    </button>
                                </span>
                            </label>
                            <label class="grid gap-2">
                                <span class="text-sm font-bold text-zinc-800">Konfirmasi</span>
                                <span class="flex h-12 overflow-hidden rounded-lg border border-zinc-200 bg-white transition focus-within:border-green-500 focus-within:ring-4 focus-within:ring-green-100">
                                    <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" placeholder="Ulangi password" autocomplete="new-password" class="min-w-0 flex-1 border-0 bg-transparent px-4 text-sm outline-none">
                                    <button type="button" class="grid w-12 place-items-center text-zinc-500 transition hover:bg-zinc-100 hover:text-green-700" @click="showConfirm = !showConfirm" aria-label="Tampilkan konfirmasi password">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke-width="2"/></svg>
                                    </button>
                                </span>
                            </label>
                        </div>

                        <div class="grid gap-2">
                            <span class="text-sm font-bold text-zinc-800">Daftar sebagai</span>
                            <div class="grid gap-2 sm:grid-cols-2">
                                @foreach (['Penonton', 'Kreator'] as $role)
                                    <button type="button" class="rounded-lg border p-4 text-left transition active:scale-[0.99]" :class="role === '{{ $role }}' ? 'border-green-500 bg-green-50 ring-4 ring-green-100' : 'border-zinc-200 bg-white hover:border-green-200'" @click="role = '{{ $role }}'">
                                        <span class="block text-sm font-extrabold text-zinc-950">{{ $role }}</span>
                                        <span class="mt-1 block text-xs leading-5 text-zinc-500">
                                            {{ $role === 'Penonton' ? 'Tonton, simpan, dan ikuti channel favorit.' : 'Upload video dan kelola channel Anda.' }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <label class="flex cursor-pointer items-start gap-3 rounded-lg bg-zinc-50 p-3 text-sm text-zinc-600">
                            <input type="checkbox" x-model="agree" class="mt-0.5 size-4 rounded border-zinc-300 text-green-600 focus:ring-green-500">
                            <span>Saya menyetujui ketentuan layanan dan kebijakan komunitas Six Videos.</span>
                        </label>

                        <button type="submit" class="h-12 rounded-full bg-green-600 px-5 text-sm font-extrabold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 active:scale-[0.99]" :class="!agree && 'opacity-60'" :disabled="!agree">Buat akun</button>
                    </form>

                    <p class="mt-6 text-center text-sm text-zinc-600">Sudah punya akun? <a href="{{ route('login') }}" class="font-extrabold text-green-700 hover:text-green-800">Login sekarang</a></p>
                </div>
            </div>
        </section>

        <section class="hidden min-h-screen border-l border-zinc-200/80 bg-white/75 px-10 py-9 lg:flex lg:flex-col">
            <div class="my-auto">
                <p class="text-sm font-extrabold uppercase text-green-700">Gabung komunitas</p>
                <h2 class="mt-3 max-w-xl text-5xl font-black leading-tight tracking-normal text-zinc-950">Mulai sebagai penonton, berkembang sebagai kreator.</h2>
                <p class="mt-5 max-w-xl text-base leading-7 text-zinc-600">Akun Six Videos memberi akses ke pengalaman personal dan studio upload yang sudah disiapkan untuk kreator baru.</p>

                <div class="mt-8 grid max-w-xl gap-4">
                    @foreach ([
                        ['01', 'Bangun feed tontonan sesuai minat Anda.'],
                        ['02', 'Kelola channel, upload video, dan simpan draft.'],
                        ['03', 'Ikuti perkembangan channel lewat dashboard kreator.'],
                    ] as $item)
                        <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm shadow-zinc-200/60">
                            <span class="text-sm font-black text-green-700">{{ $item[0] }}</span>
                            <p class="mt-2 text-lg font-extrabold leading-snug text-zinc-950">{{ $item[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
</body>
</html>
