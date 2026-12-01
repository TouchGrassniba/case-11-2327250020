<x-guest-layout title="Masuk">

    {{-- Heading --}}
    <div class="w-full max-w-2xl text-center">

        <span class="text-xs font-semibold
                     uppercase tracking-widest
                     text-indigo-600">

            Selamat Datang Kembali

        </span>

        <h1 class="mt-4 text-4xl font-bold
                   tracking-tight text-slate-900
                   sm:text-5xl lg:text-6xl">

            Masuk ke akun Anda.

        </h1>

        <p class="mx-auto mt-5 max-w-lg
                  text-base leading-relaxed
                  text-slate-500">

            Temukan peluang baru dan lanjutkan
            perjalanan belajar Anda.

        </p>

    </div>

    {{-- Login Form --}}
    <div class="mt-10 w-full max-w-md space-y-6">

        <x-alert />

        <form
            action="{{ route('login.authenticate') }}"
            method="POST"
            class="space-y-5"
        >
            @csrf

            <x-input
                name="email"
                type="email"
                label="Alamat email"
                placeholder="nama@email.com"
                autocomplete="email"
                maxlength="255"
                required
            />

            <x-input
                name="password"
                type="password"
                label="Password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
            />

            <x-button
                type="submit"
                variant="primary"
                class="mt-2 w-full"
            >
                Masuk

                <x-icon name="arrow-right"
                        class="size-4" />
            </x-button>

        </form>

        <p class="text-center text-sm text-slate-500">

            Belum memiliki akun?

            <a href="{{ route('register') }}"
               class="font-semibold text-indigo-600
                      hover:text-indigo-700">

                 Daftar sekarang

            </a>

        </p>

    </div>

</x-guest-layout>