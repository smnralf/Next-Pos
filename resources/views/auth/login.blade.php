<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
    <canvas id="canvasPartikel" style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 0; pointer-events: none;"></canvas>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const canvas = document.getElementById('canvasPartikel');
            const ctx = canvas.getContext('2d');
            let width, height;
            let partikelArray = [];

            // Bikin ukuran kanvas selalu ngepas sama layar walaupun di-resize
            function resizeKanvas() {
                width = window.innerWidth;
                height = window.innerHeight;
                canvas.width = width;
                canvas.height = height;
            }
            window.addEventListener('resize', resizeKanvas);
            resizeKanvas();

            // Bikin 60 partikel warna biru khas Tailwind
            function bikinPartikel() {
                partikelArray = []; // Kosongin dulu kalau ke-resize
                for (let i = 0; i < 60; i++) {
                    partikelArray.push({
                        x: Math.random() * width,
                        y: Math.random() * height,
                        radius: Math.random() * 3 + 1, // Ukuran titik acak
                        // Warna biru kalem yang nyambung sama tema web lo
                        color: `rgba(59, 130, 246, ${Math.random() * 0.4 + 0.1})` 
                    });
                }
            }
            bikinPartikel();

            // Fungsi buat nge-gambar partikel di kanvas
            function renderPartikel() {
                ctx.clearRect(0, 0, width, height); // Hapus frame lama
                partikelArray.forEach(p => {
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                    ctx.fillStyle = p.color;
                    ctx.fill();
                });
            }

            // Keajaiban Anime.js: Gerakin X dan Y secara acak, maju-mundur, terus-menerus
            anime({
                targets: partikelArray,
                x: () => '+=' + (Math.random() * 150 - 75), // Geser kanan/kiri
                y: () => '+=' + (Math.random() * 150 - 75), // Geser atas/bawah
                duration: () => Math.random() * 4000 + 3000, // Kecepatan gerak
                easing: 'easeInOutSine', // Gerakannya mulus
                direction: 'alternate', // Bolak-balik
                loop: true, // Gak pernah berhenti
                update: renderPartikel // Tiap gerak, gambarnya di-update
            });
        });
    </script>
</x-guest-layout>
