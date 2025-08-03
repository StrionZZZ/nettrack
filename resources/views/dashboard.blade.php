@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="text-center">
        <h1 class="text-5xl font-bold text-white mb-4">NetTrack</h1>
        <p class="text-xl text-gray-300">Sistem Manajemen Penggunaan Komputer Warnet</p>
    </div>

    {{-- Statistik --}}
    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gray-800 text-white p-6 rounded-lg shadow text-center">
            <h2 class="text-lg text-gray-400 mb-1">Pengguna Baru Hari Ini</h2>
            <div class="text-4xl font-bold">{{ $totalUsersToday }}</div>
        </div>

        <div class="bg-gray-800 text-white p-6 rounded-lg shadow text-center">
            <h2 class="text-lg text-gray-400 mb-1">Total Pendapatan</h2>
            <div class="text-4xl font-bold">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>

        <div class="bg-gray-800 text-white p-6 rounded-lg shadow text-center">
            <h2 class="text-lg text-gray-400 mb-1">Komputer Aktif</h2>
            <div class="text-4xl font-bold">{{ $activeComputers }}</div>
        </div>
    </div>

    {{-- Navigasi Menu --}}
    <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('computers.index') }}"
            class="bg-blue-600 hover:bg-blue-500 text-white p-6 rounded-lg shadow text-center transition duration-200">
            <h2 class="text-2xl font-semibold mb-2">Data Komputer</h2>
            <p class="text-gray-200">Kelola komputer yang tersedia</p>
        </a>

        <a href="{{ route('usages.index') }}"
            class="bg-green-600 hover:bg-green-500 text-white p-6 rounded-lg shadow text-center transition duration-200">
            <h2 class="text-2xl font-semibold mb-2">Riwayat Penggunaan</h2>
            <p class="text-gray-200">Lihat dan catat aktivitas pengguna</p>
        </a>
    </div>
</div>
@endsection
