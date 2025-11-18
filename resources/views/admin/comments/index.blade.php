@extends('layouts.admin_tailwind')

@section('title', 'Manajemen Komentar')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-slate-900 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">Manajemen Komentar</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Lihat dan kelola komentar yang dikirim oleh pengguna pada media galeri.</p>
            </div>
        </div>

        <!-- Filter & Search -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-200 dark:border-slate-700 p-4 sm:p-5 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">Cari Komentar / Nama User</label>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Ketik kata kunci..." class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary focus:border-transparent" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">Filter Media</label>
                    <select name="media_id" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">Semua Media</option>
                        @foreach($medias as $m)
                            <option value="{{ $m->id }}" {{ $mediaId == $m->id ? 'selected' : '' }}>
                                {{ $m->judul ?? 'Media #'.$m->id }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2 md:justify-end">
                    <button type="submit" class="inline-flex items-center px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary/90 transition-colors">
                        <i class="fa-solid fa-magnifying-glass mr-2"></i>Cari
                    </button>
                    <a href="{{ route('admin.comments.index') }}" class="inline-flex items-center px-4 py-2 rounded-lg border border-gray-300 dark:border-slate-600 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-slate-700">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-slate-800/80">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-xs text-gray-500 dark:text-gray-400">ID</th>
                            <th class="px-4 py-3 text-left font-semibold text-xs text-gray-500 dark:text-gray-400">Media</th>
                            <th class="px-4 py-3 text-left font-semibold text-xs text-gray-500 dark:text-gray-400">User</th>
                            <th class="px-4 py-3 text-left font-semibold text-xs text-gray-500 dark:text-gray-400">Komentar</th>
                            <th class="px-4 py-3 text-left font-semibold text-xs text-gray-500 dark:text-gray-400">Tanggal</th>
                            <th class="px-4 py-3 text-right font-semibold text-xs text-gray-500 dark:text-gray-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                        @forelse($comments as $comment)
                            <tr>
                                <td class="px-4 py-3 align-top text-gray-700 dark:text-gray-200">#{{ $comment->id }}</td>
                                <td class="px-4 py-3 align-top text-gray-700 dark:text-gray-200 max-w-xs">
                                    <div class="font-semibold text-gray-900 dark:text-white text-sm">
                                        {{ $comment->media->judul ?? 'Media #'.$comment->media_id }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        ID Media: {{ $comment->media_id }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-top text-gray-700 dark:text-gray-200">
                                    <div class="font-medium">{{ $comment->user->name ?? 'User #'.$comment->user_id }}</div>
                                    <div class="text-xs text-gray-500">ID: {{ $comment->user_id }}</div>
                                </td>
                                <td class="px-4 py-3 align-top text-gray-700 dark:text-gray-200 max-w-md">
                                    <div class="text-sm leading-relaxed whitespace-pre-line">{{ $comment->body }}</div>
                                </td>
                                <td class="px-4 py-3 align-top text-gray-600 dark:text-gray-300 text-xs">
                                    <div>{{ $comment->created_at->format('d M Y H:i') }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $comment->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-4 py-3 align-top text-right">
                                    <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?');" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 text-xs font-semibold border border-red-200">
                                            <i class="fa-solid fa-trash-can mr-1"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Belum ada komentar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($comments->hasPages())
                <div class="px-4 py-3 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/80 flex items-center justify-between text-xs text-gray-600 dark:text-gray-300">
                    <div>
                        Menampilkan <span class="font-semibold">{{ $comments->firstItem() }}-{{ $comments->lastItem() }}</span> dari <span class="font-semibold">{{ $comments->total() }}</span> komentar
                    </div>
                    <div class="text-right">
                        {{ $comments->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
