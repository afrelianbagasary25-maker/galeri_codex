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
                Hubungi Kami
            </h1>
            <p class="text-lg sm:text-xl text-teal-100 mb-8 max-w-2xl mx-auto">
                Kami siap membantu Anda. Silakan hubungi kami melalui formulir di bawah atau informasi kontak yang tersedia.
            </p>
        </div>
    </div>

    <!-- Contact Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
            <!-- Contact Info Cards -->
            <!-- Alamat -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-center w-14 h-14 bg-teal-100 dark:bg-teal-900 rounded-lg mb-4">
                    <i class="fas fa-map-marker-alt text-teal-600 dark:text-teal-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Alamat</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Jl. Raya Tajur, Kp. Buntar, Muarasari<br>
                    Bogor 16950, Jawa Barat
                </p>
            </div>

            <!-- Telepon -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-center w-14 h-14 bg-teal-100 dark:bg-teal-900 rounded-lg mb-4">
                    <i class="fas fa-phone text-teal-600 dark:text-teal-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Telepon</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    <a href="tel:+62251824241" class="hover:text-teal-600 dark:hover:text-teal-400 transition">
                        +62857-8009-7742
                    </a><br>

                </p>
            </div>

            <!-- Email -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-center w-14 h-14 bg-teal-100 dark:bg-teal-900 rounded-lg mb-4">
                    <i class="fas fa-envelope text-teal-600 dark:text-teal-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Email</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    <a href="mailto:info@smkn4bogor.sch.id" class="hover:text-teal-600 dark:hover:text-teal-400 transition break-all">
                        codexEx@gmail.com
                    </a>
                </p>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 sm:p-12">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Kirim Pesan</h2>

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 dark:text-green-400 mt-0.5 mr-3"></i>
                        <div>
                            <p class="text-sm text-green-700 dark:text-green-400">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.send') }}" class="space-y-6">
                @csrf

                <!-- Nama -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nama Lengkap
                    </label>
                    <input 
                        type="text" 
                        id="nama"
                        name="nama" 
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition @error('nama') border-red-500 @enderror"
                        placeholder="Nama Anda"
                        value="{{ old('nama') }}"
                        required>
                    @error('nama')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email
                    </label>
                    <input 
                        type="email" 
                        id="email"
                        name="email" 
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition @error('email') border-red-500 @enderror"
                        placeholder="email@example.com"
                        value="{{ old('email') }}"
                        required>
                    @error('email')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Telepon -->
                <div>
                    <label for="telepon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nomor Telepon
                    </label>
                    <input 
                        type="tel" 
                        id="telepon"
                        name="telepon" 
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition @error('telepon') border-red-500 @enderror"
                        placeholder="08xx xxxx xxxx"
                        value="{{ old('telepon') }}"
                        required>
                    @error('telepon')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Subjek -->
                <div>
                    <label for="subjek" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Subjek
                    </label>
                    <input 
                        type="text" 
                        id="subjek"
                        name="subjek" 
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition @error('subjek') border-red-500 @enderror"
                        placeholder="Subjek pesan Anda"
                        value="{{ old('subjek') }}"
                        required>
                    @error('subjek')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pesan -->
                <div>
                    <label for="pesan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pesan
                    </label>
                    <textarea 
                        id="pesan"
                        name="pesan" 
                        rows="6"
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition @error('pesan') border-red-500 @enderror"
                        placeholder="Tulis pesan Anda di sini..."
                        required>{{ old('pesan') }}</textarea>
                    @error('pesan')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full py-3 px-6 bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-700 hover:to-teal-600 text-white font-semibold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Kirim Pesan
                </button>
            </form>
        </div>
    </div>

    <!-- Map Section (Optional) -->
    <div class="bg-gray-100 dark:bg-slate-700 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-8 text-center">Lokasi Kami</h2>
            <div class="rounded-xl overflow-hidden shadow-lg h-96">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.7456789!2d106.8!3d-6.6!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c8b8b8b8b8b9%3A0x1234567890!2sSMKN%204%20Bogor!5e0!3m2!1sid!2sid!4v1234567890" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @keyframes blob {
        0%, 100% {
            transform: translate(0, 0) scale(1);
        }
        33% {
            transform: translate(30px, -50px) scale(1.1);
        }
        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }
    }

    .animate-blob {
        animation: blob 7s infinite;
    }

    .animation-delay-2000 {
        animation-delay: 2s;
    }
</style>
@endpush

@endsection
