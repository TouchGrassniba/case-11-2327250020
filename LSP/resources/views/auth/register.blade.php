<x-guest-layout title="Daftar Akun">

    {{-- Heading --}}
    <div class="w-full max-w-2xl text-center">

        <span class="text-xs font-semibold
                     uppercase tracking-widest
                     text-indigo-600">

            Mulai Perjalanan Anda

        </span>

        <h1 class="mt-4 text-4xl font-bold
                   tracking-tight text-slate-900
                   sm:text-5xl lg:text-6xl">

            Buat akun baru.

        </h1>

        <p class="mx-auto mt-5 max-w-lg
                  text-base leading-relaxed
                  text-slate-500">

            Bergabung dan temukan seminar yang
            sesuai dengan minat Anda.

        </p>

    </div>

    {{-- Register Form --}}
    <div class="mt-10 w-full max-w-md space-y-6">

        <x-alert />

        <form
            action="{{ route('register.store') }}"
            method="POST"
            class="space-y-4"
        >
            @csrf

            <x-input
                name="name"
                label="Nama lengkap"
                placeholder="Nama lengkap Anda"
                autocomplete="name"
                maxlength="100"
                required
            />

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
                name="phone"
                type="tel"
                label="Nomor telepon"
                placeholder="08xxxxxxxxxx"
                autocomplete="tel"
                maxlength="20"
                required
            />

            <x-input
                name="institution"
                label="Asal instansi (opsional)"
                placeholder="Universitas atau perusahaan"
                autocomplete="organization"
                maxlength="150"
            />

            <div class="grid grid-cols-1 gap-4
                        sm:grid-cols-2">

                <x-input
                    name="password"
                    type="password"
                    label="Password"
                    placeholder="Min. 8 karakter"
                    autocomplete="new-password"
                    minlength="8"
                    maxlength="72"
                    required
                />

                <x-input
                    name="password_confirmation"
                    type="password"
                    label="Konfirmasi password"
                    placeholder="Ulangi password"
                    autocomplete="new-password"
                    required
                />

            </div>

            <p class="text-xs leading-relaxed
                      text-slate-500">

                Akun Anda akan diverifikasi oleh admin
                sebelum dapat melakukan pendaftaran seminar.

            </p>

            <x-button
                type="submit"
                variant="primary"
                class="mt-2 w-full"
            >
                Buat akun

                <x-icon name="arrow-right"
                        class="size-4" />
            </x-button>

        </form>

        <p class="text-center text-sm text-slate-500">

            Sudah memiliki akun?

            <a href="{{ route('login') }}"
               class="font-semibold text-indigo-600
                      hover:text-indigo-700">

                 Masuk sekarang 

            </a>

        </p>

    </div>

</x-guest-layout>