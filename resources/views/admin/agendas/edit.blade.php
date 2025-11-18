@extends('layouts.admin_tailwind')

@section('content')
<div class="max-w-2xl">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Agenda</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Perbarui informasi agenda</p>
    </div>

    <!-- Form -->
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-6">
        <form method="POST" action="{{ route('admin.agendas.update', $agenda) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div>
                <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    <i class="fa-solid fa-heading mr-2"></i>Judul Agenda
                </label>
                <input type="text" name="judul" value="{{ old('judul', $agenda->judul) }}" required
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary @error('judul') ring-2 ring-red-500 @enderror"
                    placeholder="Masukkan judul agenda">
                @error('judul')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    <i class="fa-solid fa-align-left mr-2"></i>Deskripsi
                </label>
                <textarea name="deskripsi" rows="4"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary @error('deskripsi') ring-2 ring-red-500 @enderror"
                    placeholder="Masukkan deskripsi agenda">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
                @error('deskripsi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Mulai -->
            <div>
                <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    <i class="fa-solid fa-calendar-check mr-2"></i>Tanggal & Waktu Mulai
                </label>
                <input type="text" name="tanggal_mulai" value="{{ old('tanggal_mulai', $agenda->tanggal_mulai->format('d/m/Y H:i')) }}" required placeholder="dd/mm/yyyy HH:mm"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary @error('tanggal_mulai') ring-2 ring-red-500 @enderror">
                <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">Format: dd/mm/yyyy HH:mm (contoh: 24/11/2025 09:10)</p>
                @error('tanggal_mulai')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Selesai -->
            <div>
                <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    <i class="fa-solid fa-calendar-xmark mr-2"></i>Tanggal & Waktu Selesai (Opsional)
                </label>
                <input type="text" name="tanggal_selesai" value="{{ old('tanggal_selesai', $agenda->tanggal_selesai?->format('d/m/Y H:i')) }}" placeholder="dd/mm/yyyy HH:mm"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary @error('tanggal_selesai') ring-2 ring-red-500 @enderror">
                <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">Format: dd/mm/yyyy HH:mm (contoh: 25/11/2025 09:07)</p>
                @error('tanggal_selesai')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Lokasi -->
            <div>
                <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    <i class="fa-solid fa-map-marker-alt mr-2"></i>Lokasi (Opsional)
                </label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $agenda->lokasi) }}"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary @error('lokasi') ring-2 ring-red-500 @enderror"
                    placeholder="Masukkan lokasi agenda">
                @error('lokasi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    <i class="fa-solid fa-flag mr-2"></i>Status
                </label>
                <select name="status" required
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary @error('status') ring-2 ring-red-500 @enderror">
                    <option value="">Pilih Status</option>
                    <option value="aktif" {{ old('status', $agenda->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="selesai" {{ old('status', $agenda->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ old('status', $agenda->status) === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                @error('status')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    <i class="fa-solid fa-tag mr-2"></i>Kategori
                </label>
                <select name="kategori" required
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary @error('kategori') ring-2 ring-red-500 @enderror">
                    <option value="">Pilih Kategori</option>
                    <option value="akademik" {{ old('kategori', $agenda->kategori) === 'akademik' ? 'selected' : '' }}>Akademik</option>
                    <option value="ekstrakurikuler" {{ old('kategori', $agenda->kategori) === 'ekstrakurikuler' ? 'selected' : '' }}>Ekstrakurikuler</option>
                    <option value="umum" {{ old('kategori', $agenda->kategori) === 'umum' ? 'selected' : '' }}>Umum</option>
                </select>
                @error('kategori')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-lg transition font-medium">
                    <i class="fa-solid fa-save mr-2"></i>Perbarui Agenda
                </button>
                <a href="{{ route('admin.agendas.index') }}" class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-900 dark:text-white rounded-lg transition font-medium text-center">
                    <i class="fa-solid fa-times mr-2"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
