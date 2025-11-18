<!-- Detail User Modal -->
<template x-if="showDetailModal && selectedUser">
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-2xl max-w-3xl w-full max-h-90vh overflow-y-auto">
            <!-- Header dengan Gradient -->
            <div class="bg-gradient-to-r from-teal-600 to-cyan-600 px-6 py-8 text-white flex justify-between items-start sticky top-0">
                <div class="flex items-center gap-4">
                    <div x-show="selectedUser.photo_path" class="w-20 h-20 rounded-full border-4 border-white shadow-lg overflow-hidden">
                        <img :src="'/storage/' + selectedUser.photo_path" class="w-full h-full object-cover">
                    </div>
                    <div x-show="!selectedUser.photo_path" :class="getAvatarColor(selectedUser.name)" class="w-20 h-20 rounded-full border-4 border-white shadow-lg flex items-center justify-center text-2xl font-bold">
                        <span x-text="getInitials(selectedUser.name)"></span>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold" x-text="selectedUser.name"></h2>
                        <p class="text-cyan-100 flex items-center gap-1 mt-1">
                            <i class="fa-solid fa-envelope"></i>
                            <span x-text="selectedUser.email"></span>
                        </p>
                        <div class="flex gap-2 mt-2">
                            <span :class="selectedUser.role === 'admin' ? 'bg-teal-700' : 'bg-blue-700'" class="px-2 py-1 rounded text-xs font-semibold">
                                <span x-text="selectedUser.role === 'admin' ? 'Admin' : 'Guest'"></span>
                            </span>
                            <span :class="selectedUser.status ? 'bg-green-700' : 'bg-red-700'" class="px-2 py-1 rounded text-xs font-semibold">
                                <span x-text="selectedUser.status ? 'Aktif' : 'Tidak Aktif'"></span>
                            </span>
                        </div>
                    </div>
                </div>
                <button @click="closeModal()" class="text-white hover:text-gray-200 text-2xl">
                    <i class="fa-solid fa-x"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="p-6 space-y-6">
                <!-- Informasi Akun -->
                <section>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-user-circle text-teal-600"></i>
                        Informasi Akun
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Nama Lengkap</p>
                            <p class="text-gray-900 dark:text-white" x-text="selectedUser.name"></p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Email</p>
                            <p class="text-gray-900 dark:text-white" x-text="selectedUser.email"></p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Role</p>
                            <p class="text-gray-900 dark:text-white" x-text="selectedUser.role === 'admin' ? 'Administrator' : 'Guest'"></p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Status</p>
                            <p class="text-gray-900 dark:text-white" x-text="selectedUser.status ? 'Aktif' : 'Tidak Aktif'"></p>
                        </div>
                    </div>
                </section>

                <!-- Timeline -->
                <section>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-clock text-teal-600"></i>
                        Timeline
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 text-sm">
                            <i class="fa-solid fa-calendar text-gray-400"></i>
                            <span class="text-gray-600 dark:text-gray-400">Terdaftar:</span>
                            <span class="font-semibold text-gray-900 dark:text-white" x-text="formatDate(selectedUser.created_at)"></span>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <i class="fa-solid fa-user-check text-gray-400"></i>
                            <span class="text-gray-600 dark:text-gray-400">Terakhir Login:</span>
                            <span class="font-semibold text-gray-900 dark:text-white" x-text="selectedUser.last_login_at ? formatDate(selectedUser.last_login_at) : 'Belum pernah'"></span>
                        </div>
                    </div>
                </section>

                <!-- Bio -->
                <template x-if="selectedUser.bio">
                    <section>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-file-text text-teal-600"></i>
                            Bio
                        </h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed" x-text="selectedUser.bio"></p>
                    </section>
                </template>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 dark:bg-slate-700/50 px-6 py-4 border-t border-gray-200 dark:border-slate-700 flex justify-between gap-3 sticky bottom-0">
                <button @click="closeModal()" class="px-6 py-2.5 bg-white dark:bg-slate-700 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-slate-600 rounded-lg hover:bg-gray-50 transition font-semibold">
                    Tutup
                </button>
                <div class="flex gap-2">
                    <button @click="openEditModal(selectedUser)" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition flex items-center gap-2">
                        <i class="fa-solid fa-edit"></i>
                        Edit
                    </button>
                    <button @click="openResetModal(selectedUser)" class="px-6 py-2.5 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-semibold transition flex items-center gap-2">
                        <i class="fa-solid fa-key"></i>
                        Reset Password
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
