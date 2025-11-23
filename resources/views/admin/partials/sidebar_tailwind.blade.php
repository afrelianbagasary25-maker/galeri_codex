<aside
    class="fixed inset-y-0 left-0 z-40 w-64 bg-white dark:bg-slate-800 shadow-md border-r border-gray-200 dark:border-slate-700 transform transition-transform duration-200 ease-out lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <div class="h-16 border-b border-gray-200 dark:border-slate-700 flex items-center px-6">
        <span class="text-xs font-semibold tracking-widest text-gray-400 dark:text-gray-500 uppercase">
            Admin Panel
        </span>
    </div>

    <nav class="py-4 space-y-1.5 text-sm">
        <div class="px-5 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wide mb-1">
            Menu
        </div>

        @php
            function navActive($pattern) {
                return request()->routeIs($pattern) ? 'is-active' : '';
            }
        @endphp

        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center mx-3 px-4 py-2.5 rounded-lg cursor-pointer transition-colors duration-150 sidebar-item {{ navActive('admin.dashboard') }}">
            <i class="fa-solid fa-house w-5 text-gray-400 dark:text-gray-500"></i>
            <span class="ml-3">Dashboard</span>
        </a>

        <a href="{{ route('admin.media.index') }}"
           class="flex items-center mx-3 px-4 py-2.5 rounded-lg cursor-pointer transition-colors duration-150 sidebar-item {{ navActive('admin.media.*') }}">
            <i class="fa-solid fa-image w-5 text-gray-400 dark:text-gray-500"></i>
            <span class="ml-3">Media</span>
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="flex items-center mx-3 px-4 py-2.5 rounded-lg cursor-pointer transition-colors duration-150 sidebar-item {{ navActive('admin.categories.*') }}">
            <i class="fa-solid fa-folder w-5 text-gray-400 dark:text-gray-500"></i>
            <span class="ml-3">Kategori</span>
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="flex items-center mx-3 px-4 py-2.5 rounded-lg cursor-pointer transition-colors duration-150 sidebar-item {{ navActive('admin.users.*') }}">
            <i class="fa-solid fa-users w-5 text-gray-400 dark:text-gray-500"></i>
            <span class="ml-3">Pengguna</span>
        </a>

        <a href="{{ route('admin.agendas.index') }}"
           class="flex items-center mx-3 px-4 py-2.5 rounded-lg cursor-pointer transition-colors duration-150 sidebar-item {{ navActive('admin.agendas.*') }}">
            <i class="fa-solid fa-calendar-days w-5 text-gray-400 dark:text-gray-500"></i>
            <span class="ml-3">Agenda</span>
        </a>

        <a href="{{ route('admin.comments.index') }}"
           class="flex items-center mx-3 px-4 py-2.5 rounded-lg cursor-pointer transition-colors duration-150 sidebar-item {{ navActive('admin.comments.*') }}">
            <i class="fa-solid fa-comments w-5 text-gray-400 dark:text-gray-500"></i>
            <span class="ml-3">Komentar</span>
        </a>

    </nav>
</aside>

<script>
    document.addEventListener('alpine:init', () => {
        // Enhance active / hover styling
        const applyStyles = () => {
            document.querySelectorAll('.sidebar-item').forEach(el => {
                // Remove all style classes first
                el.classList.remove(
                    'bg-primary-soft', 'text-primary-dark', 'font-semibold',
                    'text-gray-600', 'hover:bg-gray-100', 'hover:text-gray-900',
                    'dark:text-gray-300', 'dark:hover:bg-slate-700', 'dark:hover:text-white',
                    'bg-primary', 'dark:bg-primary-dark', 'text-white', 'dark:text-white'
                );
                
                const icon = el.querySelector('i');
                if (icon) {
                    icon.classList.remove('text-primary-dark', 'text-white');
                }
                
                if (el.classList.contains('is-active')) {
                    // Active state - dengan dark mode support
                    el.classList.add('bg-primary', 'dark:bg-primary-dark', 'text-white', 'font-semibold');
                    if (icon) {
                        icon.classList.remove('text-gray-400', 'dark:text-gray-500');
                        icon.classList.add('text-white');
                    }
                } else {
                    // Normal state - dengan dark mode support
                    el.classList.add('text-gray-600', 'dark:text-gray-300', 'hover:bg-gray-100', 'dark:hover:bg-slate-700', 'hover:text-gray-900', 'dark:hover:text-white');
                }
            });
        };
        
        // Apply styles on init
        applyStyles();
        
        // Reapply when dark mode changes
        document.addEventListener('darkModeChanged', applyStyles);
    });
</script>