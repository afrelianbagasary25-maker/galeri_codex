<!DOCTYPE html>
<html lang="id" x-data="{ sidebarOpen: false, darkMode: false }" x-bind:class="darkMode ? 'dark' : ''">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') - Galeri Sekolah</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#1a7a8a',
                            light: '#2d9caa',
                            dark: '#0f6674',
                        },
                        secondary: {
                            DEFAULT: '#f59e0b',
                            dark: '#ff8c00',
                        },
                        graybg: {
                            light: '#f3f4f6',
                            mid: '#e5e7eb',
                        },
                    },
                },
            },
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <style>
        /* Smooth dark mode transitions */
        body, main, aside, nav, section, 
        div[class*="bg-"], 
        div[class*="text-"],
        h1, h2, h3, h4, h5, h6, p, span, a, button,
        .card, table, thead, tbody, tr, td, th {
            transition: background-color 0.35s cubic-bezier(0.4, 0, 0.2, 1), 
                        color 0.35s cubic-bezier(0.4, 0, 0.2, 1), 
                        border-color 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                        box-shadow 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Prevent transition on page load */
        .preload * {
            transition: none !important;
        }
        
        /* Hide elements before Alpine loads */
        [x-cloak] {
            display: none !important;
        }
        
        /* Force GPU acceleration for smoother transitions */
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-graybg-light dark:bg-slate-900 text-gray-800 dark:text-gray-100 antialiased preload">

<div
    x-data="{
        loading: false,
        toasts: [],
        addToast(msg, type = 'success') {
            const id = Date.now();
            this.toasts.push({ id, msg, type });
            setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id) }, 3000);
        }
    }"
    @notify.window="addToast($event.detail.message, $event.detail.type)"
    class="min-h-screen flex flex-col"
>
    <!-- Toast Notifications -->
    <div class="fixed z-50 inset-0 flex flex-col items-end justify-start px-4 py-6 pointer-events-none">
        <template x-for="toast in toasts" :key="toast.id">
            <div
                class="mt-3 w-full max-w-sm bg-white dark:bg-slate-800 shadow-lg rounded-lg ring-1 ring-black/5 pointer-events-auto"
                x-transition
            >
                <div class="p-4 flex">
                    <div class="flex-shrink-0">
                        <i class="fa-solid fa-circle-check text-emerald-500" x-show="toast.type === 'success'"></i>
                        <i class="fa-solid fa-circle-exclamation text-red-500" x-show="toast.type === 'error'"></i>
                    </div>
                    <div class="ml-3 w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100" x-text="toast.msg"></p>
                    </div>
                    <button class="ml-4 text-gray-400 hover:text-gray-500" @click="toasts = toasts.filter(t => t.id !== toast.id)">
                        <span class="sr-only">Close</span>
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        </template>
    </div>

    <!-- Navbar -->
    @include('admin.partials.navbar_tailwind')

    <div class="flex flex-1 pt-16">
        <!-- Sidebar -->
        @include('admin.partials.sidebar_tailwind')

        <!-- Overlay mobile -->
        <div
            class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
        ></div>

        <!-- Main Content -->
        <main class="flex-1 min-h-screen bg-graybg-light dark:bg-slate-900 transition-colors lg:ml-72">
            <div class="w-full max-w-7xl px-4 sm:px-6 lg:px-8 py-6 space-y-6">

                <!-- Page Content with simple loading state -->
                <div x-show="!loading" x-transition.opacity>
                    @yield('content')
                </div>

                <div x-show="loading" x-transition.opacity class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="h-32 bg-gray-200 dark:bg-slate-700 rounded-xl animate-pulse"></div>
                        <div class="h-32 bg-gray-200 dark:bg-slate-700 rounded-xl animate-pulse"></div>
                        <div class="h-32 bg-gray-200 dark:bg-slate-700 rounded-xl animate-pulse"></div>
                    </div>
                    <div class="h-64 bg-gray-200 dark:bg-slate-700 rounded-xl animate-pulse"></div>
                </div>

            </div>
        </main>
    </div>
</div>

@stack('scripts')

<script>
    // Remove preload class after a short delay to enable smooth transitions
    setTimeout(() => {
        document.body.classList.remove('preload');
    }, 100);
    
    // Smooth color scheme transition
    document.addEventListener('alpine:init', () => {
        // Watch for dark mode changes
        Alpine.effect(() => {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.style.colorScheme = 'dark';
            } else {
                html.style.colorScheme = 'light';
            }
        });
    });
</script>
</body>
</html>
