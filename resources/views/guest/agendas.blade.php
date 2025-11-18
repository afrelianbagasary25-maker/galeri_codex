@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-50 to-white dark:from-slate-900 dark:to-slate-800">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-teal-700 via-teal-600 to-slate-700 text-white py-16 sm:py-24 overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-teal-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-slate-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-4 leading-tight">
                Agenda Sekolah
            </h1>
            <p class="text-lg sm:text-xl text-teal-100 mb-8 max-w-2xl mx-auto">
                Jadwal kegiatan dan acara SMKN 4 Bogor
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Controls Section -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
            <!-- Search Bar -->
            <div class="lg:col-span-2">
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="Cari agenda..." 
                        class="w-full px-4 py-3 pl-12 rounded-lg border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                    <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>

            <!-- Sort -->
            <div>
                <select id="sortSelect" class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                    <option value="terdekat">Terdekat</option>
                    <option value="terbaru">Terbaru</option>
                    <option value="terlama">Terlama</option>
                </select>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2 mb-8 pb-4 border-b border-gray-200 dark:border-slate-700">
            <button class="filter-tab active px-4 py-2 rounded-full bg-teal-500 text-white transition" data-filter="semua">
                <i class="fa-solid fa-list mr-2"></i>Semua
            </button>
            <button class="filter-tab px-4 py-2 rounded-full bg-gray-200 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-slate-600 transition" data-filter="akademik">
                <i class="fa-solid fa-book mr-2"></i>Akademik
            </button>
            <button class="filter-tab px-4 py-2 rounded-full bg-gray-200 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-slate-600 transition" data-filter="ekstrakurikuler">
                <i class="fa-solid fa-star mr-2"></i>Ekstrakurikuler
            </button>
            <button class="filter-tab px-4 py-2 rounded-full bg-gray-200 dark:bg-slate-700 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-slate-600 transition" data-filter="umum">
                <i class="fa-solid fa-megaphone mr-2"></i>Umum
            </button>
        </div>

        <!-- Agenda List -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="agendaContainer">
            @forelse($agendas as $agenda)
            <div class="agenda-card group bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-200 dark:border-slate-700 cursor-pointer transform hover:-translate-y-1"
                data-category="{{ strtolower($agenda->kategori ?? 'umum') }}"
                data-date="{{ $agenda->tanggal_mulai->timestamp }}">
                
                <!-- Card Header with Status -->
                <div class="relative h-32 bg-gradient-to-r from-teal-400 to-blue-500 p-4 flex flex-col justify-between">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-white font-bold text-lg line-clamp-2">{{ $agenda->judul }}</h3>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ml-2 flex-shrink-0
                            @if($agenda->status === 'aktif') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                            @elseif($agenda->status === 'selesai') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                            @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                            @endif">
                            {{ ucfirst($agenda->status) }}
                        </span>
                    </div>
                    
                    <!-- Today Indicator -->
                    @if($agenda->tanggal_mulai->isToday())
                    <div class="inline-flex items-center text-white text-xs font-semibold bg-white/20 px-2 py-1 rounded w-fit">
                        <i class="fa-solid fa-star mr-1"></i>Hari Ini
                    </div>
                    @endif
                </div>

                <!-- Card Body -->
                <div class="p-4 space-y-3">
                    <!-- Date & Time -->
                    <div class="flex items-start gap-3 text-sm">
                        <i class="fa-solid fa-calendar-days text-teal-500 mt-0.5 flex-shrink-0"></i>
                        <div>
                            <p class="text-gray-900 dark:text-white font-medium">
                                {{ $agenda->tanggal_mulai->format('d M Y') }}
                            </p>
                            <p class="text-gray-600 dark:text-gray-400">
                                {{ $agenda->tanggal_mulai->format('H:i') }}
                                @if($agenda->tanggal_selesai)
                                    - {{ $agenda->tanggal_selesai->format('H:i') }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Location -->
                    @if($agenda->lokasi)
                    <div class="flex items-start gap-3 text-sm">
                        <i class="fa-solid fa-map-marker-alt text-teal-500 mt-0.5 flex-shrink-0"></i>
                        <p class="text-gray-600 dark:text-gray-400">{{ $agenda->lokasi }}</p>
                    </div>
                    @endif

                    <!-- Description -->
                    @if($agenda->deskripsi)
                    <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-2">
                        {{ $agenda->deskripsi }}
                    </p>
                    @endif
                </div>

                <!-- Card Footer -->
                <div class="px-4 py-3 bg-gray-50 dark:bg-slate-700/50 border-t border-gray-200 dark:border-slate-700">
                    <a href="{{ route('agenda.show', $agenda) }}" class="inline-flex items-center text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 text-sm font-medium transition">
                        Lihat Detail
                        <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <i class="fa-solid fa-calendar-xmark text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-600 dark:text-gray-400 text-lg">Belum ada agenda</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($agendas->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $agendas->links() }}
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterTabs = document.querySelectorAll('.filter-tab');
    const agendaCards = document.querySelectorAll('.agenda-card');
    const searchInput = document.getElementById('searchInput');
    const sortSelect = document.getElementById('sortSelect');

    // Filter functionality
    filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const filter = this.dataset.filter;
            
            // Update active tab
            filterTabs.forEach(t => {
                t.classList.remove('bg-teal-500', 'text-white');
                t.classList.add('bg-gray-200', 'dark:bg-slate-700', 'text-gray-900', 'dark:text-white');
            });
            this.classList.remove('bg-gray-200', 'dark:bg-slate-700', 'text-gray-900', 'dark:text-white');
            this.classList.add('bg-teal-500', 'text-white');

            // Filter cards
            agendaCards.forEach(card => {
                if (filter === 'semua' || card.dataset.category === filter) {
                    card.style.display = 'block';
                    setTimeout(() => card.style.opacity = '1', 10);
                } else {
                    card.style.opacity = '0';
                    setTimeout(() => card.style.display = 'none', 300);
                }
            });
        });
    });

    // Search functionality
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        agendaCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const description = card.querySelector('p')?.textContent.toLowerCase() || '';
            if (title.includes(searchTerm) || description.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Sort functionality
    sortSelect.addEventListener('change', function() {
        const container = document.getElementById('agendaContainer');
        const cards = Array.from(agendaCards);
        
        cards.sort((a, b) => {
            const dateA = parseInt(a.dataset.date);
            const dateB = parseInt(b.dataset.date);
            
            if (this.value === 'terdekat') {
                return dateA - dateB;
            } else if (this.value === 'terbaru') {
                return dateB - dateA;
            } else if (this.value === 'terlama') {
                return dateA - dateB;
            }
        });

        cards.forEach(card => container.appendChild(card));
    });
});
</script>

<style>
.agenda-card {
    transition: all 0.3s ease;
    opacity: 1;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
