<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pengaturan Aplikasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="font-bold text-lg mb-4">Pengaturan Absensi</h3>
                    
                    @if(session('success'))
                        <div class="bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 p-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('settings.update') }}" method="POST" class="max-w-md">
                        @csrf
                        @method('PATCH')
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Minimal Jam Pulang</label>
                            <input type="time" name="min_clock_out_time" value="{{ $minClockOutTime }}" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900" required>
                            <p class="text-sm text-gray-500 mt-1">Pegawai tidak dapat melakukan absen pulang sebelum jam ini.</p>
                            @error('min_clock_out_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Simpan Pengaturan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
