<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Pegawai Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('employees.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Nama</label>
                            <input type="text" name="name" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Email</label>
                            <input type="email" name="email" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">NIP</label>
                            <input type="text" name="nip" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Jabatan</label>
                            <input type="text" name="position" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Password</label>
                            <input type="password" name="password" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900" required>
                        </div>

                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
