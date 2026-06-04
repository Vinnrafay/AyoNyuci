<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AyoNyuci</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- Icons --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Alpine.js x-cloak styles to prevent flashing --}}
    <style>
        [x-cloak] { display: none !important; }
    </style>

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#f4f7fb]">
    <div class="flex min-h-screen">
        @include('layouts.navigation')

        <main class="flex-1 min-w-0">
            @yield('content')
        </main>
    </div>

    <!-- Global Top-Center Toast Notifications Container -->
    <div id="toast-container" class="fixed top-5 left-1/2 -translate-x-1/2 z-50 flex flex-col items-center gap-2.5 pointer-events-none w-full max-w-sm px-4">
        @if(session('success'))
            <div class="toast-item flex items-center justify-between gap-3 rounded-xl border border-emerald-100 bg-white px-4 py-3.5 shadow-lg shadow-emerald-500/5 pointer-events-auto transition-all duration-300 transform -translate-y-10 opacity-0" data-type="success">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100">
                        <i class="fa-solid fa-circle-check text-xs"></i>
                    </span>
                    <span class="text-xs font-bold text-slate-800">{{ session('success') }}</span>
                </div>
                <button onclick="closeToast(this)" class="text-slate-400 hover:text-slate-650 transition ml-2 shrink-0">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="toast-item flex items-center justify-between gap-3 rounded-xl border border-rose-100 bg-white px-4 py-3.5 shadow-lg shadow-rose-500/5 pointer-events-auto transition-all duration-300 transform -translate-y-10 opacity-0" data-type="error">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-600 border border-rose-100">
                        <i class="fa-solid fa-circle-exclamation text-xs"></i>
                    </span>
                    <span class="text-xs font-bold text-slate-800">{{ session('error') }}</span>
                </div>
                <button onclick="closeToast(this)" class="text-slate-400 hover:text-slate-650 transition ml-2 shrink-0">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- Global Toast Script Handler -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toasts = document.querySelectorAll('.toast-item');
            toasts.forEach(toast => {
                // Smooth slide down and fade in
                setTimeout(() => {
                    toast.classList.remove('-translate-y-10', 'opacity-0');
                    toast.classList.add('translate-y-0', 'opacity-100');
                }, 100);

                // Auto dismiss after 4 seconds
                setTimeout(() => {
                    dismissToast(toast);
                }, 4000);
            });
        });

        function dismissToast(toast) {
            if (!toast) return;
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('-translate-y-10', 'opacity-0');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }

        function closeToast(btn) {
            const toast = btn.closest('.toast-item');
            dismissToast(toast);
        }
    </script>
</body>
</html>