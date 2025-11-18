<nav
    class="fixed top-0 inset-x-0 z-40 bg-gradient-to-r from-primary-dark via-primary to-primary-light shadow-md"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Left: Logo + Brand -->
            <div class="flex items-center space-x-3">
                <div class="flex items-center space-x-2">
                    <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center">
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
                            class="w-full pl-9 pr-3 py-1.5 text-sm rounded-full bg-white/10 border border-white/20 text-white placeholder:text-white/60 focus:outline-none focus:ring-2 focus:ring-secondary"
                        >
                    </div>
                </div>
            </div>

            <!-- Right: Dark mode, notifications, user -->
            <div class="flex items-center space-x-4 text-white">
                <!-- Dark mode toggle -->
                <button
                    class="hidden sm:inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 transition-all duration-200 hover:scale-105 relative"
                    @click="darkMode = !darkMode"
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
                <button class="relative inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 transition">
                    <i class="fa-regular fa-bell text-lg"></i>
                    <span class="absolute -top-1 -right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-semibold leading-none text-white bg-secondary-dark rounded-full">
                        3
                    </span>
                </button>

                <!-- User dropdown -->
                <div x-data="{ open:false }" class="relative">
                    <button
                        @click="open = !open"
                        class="flex items-center space-x-2 bg-white/10 hover:bg-white/20 px-2.5 py-1.5 rounded-full"
                    >
                        <div class="w-8 h-8 rounded-full bg-white/80 flex items-center justify-center text-primary-dark font-bold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A',0,1)) }}
                        </div>
                        <span class="hidden sm:inline text-sm font-medium">
                            {{ auth()->user()->name ?? 'Admin' }}
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs hidden sm:inline"></i>
                    </button>

                    <div
                        x-show="open"
                        @click.away="open=false"
                        x-transition
                        class="absolute right-0 mt-2 w-44 bg-white dark:bg-slate-800 rounded-md shadow-lg ring-1 ring-black/5 py-1 text-sm z-50"
                    >
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 hover:bg-gray-100 dark:hover:bg-slate-700 text-red-600 dark:text-red-400">
                                <i class="fa-solid fa-right-from-bracket mr-2"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
