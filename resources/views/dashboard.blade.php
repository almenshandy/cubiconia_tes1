<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4">Absensi Hari Ini</h3>

                    @if(session('success'))
                        <div class="bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 p-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 p-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="flex flex-col gap-4">
                        @if(!$attendance)
                            <div class="text-gray-600 dark:text-gray-400">Anda belum absen masuk hari ini.</div>
                            <form action="{{ route('attendance.clockIn') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                                    Absen Masuk
                                </button>
                            </form>
                        @elseif(!$attendance->clock_out)
                            <div class="text-gray-600 dark:text-gray-400">
                                Waktu Masuk: <span class="font-bold border-b border-gray-400">{{ $attendance->clock_in }}</span>
                            </div>
                            <form action="{{ route('attendance.clockOut') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                    Absen Pulang
                                </button>
                            </form>
                        @else
                            <div class="text-green-600 dark:text-green-400 font-medium">
                                Anda sudah menyelesaikan absensi hari ini.
                            </div>
                            <div class="grid grid-cols-2 gap-4 max-w-xs mt-2">
                                <div class="p-3 bg-gray-100 dark:bg-gray-700 rounded">
                                    <div class="text-xs text-gray-500">Jam Masuk</div>
                                    <div class="font-bold">{{ $attendance->clock_in }}</div>
                                </div>
                                <div class="p-3 bg-gray-100 dark:bg-gray-700 rounded">
                                    <div class="text-xs text-gray-500">Jam Pulang</div>
                                    <div class="font-bold">{{ $attendance->clock_out }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
