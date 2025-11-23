<nav
    class="fixed top-0 inset-x-0 z-40 bg-gradient-to-r from-primary-dark via-primary to-primary-light dark:from-slate-800 dark:via-slate-800 dark:to-slate-700 shadow-md transition-colors"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Left: Logo + Brand + Hamburger -->
            <div class="flex items-center space-x-3">
                <!-- Hamburger button for mobile -->
                <button
                    @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 text-white transition-all"
                >
                    <i class="fa-solid fa-bars"></i>
                </button>
                
                <div class="flex items-center space-x-2">
                    <div class="w-9 h-9 rounded-xl bg-white/15 dark:bg-white/10 flex items-center justify-center">
                        <i class="fa-solid fa-school text-white"></i>
                    </div>
                    <span class="text-white font-semibold text-lg tracking-wide">
                        Galeri Sekolah
                    </span>
                </div>
            </div>

            <!-- Center: Optional search -->
            <div class="hidden md:flex flex-1 justify-center px-4">
                <div class="w-full max-w-md">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-white/70">
                            <i class="fa-solid fa-magnifying-glass text-sm"></i>
                        </span>
                        <input
                            type="text"
                            placeholder="Cari media, pengguna, atau aktivitas..."
                            class="w-full pl-9 pr-3 py-1.5 text-sm rounded-full bg-white/10 dark:bg-white/5 border border-white/20 dark:border-white/10 text-white placeholder:text-white/60 dark:placeholder:text-white/50 focus:outline-none focus:ring-2 focus:ring-secondary transition-all"
                        >
                    </div>
                </div>
            </div>

            <!-- Right: Dark mode, notifications, user -->
            <div class="flex items-center space-x-4 text-white">
                <!-- Dark mode toggle -->
                <button
                    class="hidden sm:inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 dark:bg-white/5 dark:hover:bg-white/10 transition-all duration-200 hover:scale-105 relative"
                    @click="toggleDarkMode()"
                    title="Toggle Dark Mode"
                >
                    <div class="relative w-4 h-4">
                        <i class="fa-solid fa-moon text-sm absolute inset-0 flex items-center justify-center transition-all duration-300" 
                           :class="darkMode ? 'opacity-0 rotate-180 scale-0' : 'opacity-100 rotate-0 scale-100'"
                           x-cloak></i>
                        <i class="fa-solid fa-sun text-sm absolute inset-0 flex items-center justify-center transition-all duration-300" 
                           :class="!darkMode ? 'opacity-0 -rotate-180 scale-0' : 'opacity-100 rotate-0 scale-100'"
                           x-cloak></i>
                    </div>
                </button>

                <!-- Notifications -->
                <button class="relative inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 dark:bg-white/5 dark:hover:bg-white/10 transition-all" title="Notifikasi">
                    <i class="fa-regular fa-bell text-lg"></i>
                    <span class="absolute -top-1 -right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-semibold leading-none text-white bg-secondary-dark dark:bg-red-500 rounded-full">
                        3
                    </span>
                </button>

                <!-- User dropdown -->
                <div x-data="{ open:false }" class="relative">
                    <button
                        @click="open = !open"
                        class="flex items-center space-x-2 bg-white/10 hover:bg-white/20 dark:bg-white/5 dark:hover:bg-white/10 px-2.5 py-1.5 rounded-full transition-all"
                    >
                        <div class="w-8 h-8 rounded-full bg-white/80 dark:bg-white/70 flex items-center justify-center text-primary-dark dark:text-slate-800 font-bold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A',0,1)) }}
                        </div>
                        <span class="hidden sm:inline text-sm font-medium">
                            {{ auth()->user()->name ?? 'Admin' }}
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs hidden sm:inline transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>

                    <div
                        x-show="open"
                        @click.away="open=false"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-lg shadow-lg ring-1 ring-black/5 dark:ring-white/10 py-1 text-sm z-50"
                        x-cloak
                    >
                        <div class="px-4 py-2 border-b border-gray-100 dark:border-slate-700">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Signed in as</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ auth()->user()->email ?? 'admin@example.com' }}</p>
                        </div>
                        
                       
                        
                        <div class="border-t border-gray-100 dark:border-slate-700 my-1"></div>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                <i class="fa-solid fa-right-from-bracket mr-2 w-4"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>