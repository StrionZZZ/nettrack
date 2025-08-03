@extends('layouts.app')

@section('content')
    <div class="container mt-4 text-white">
        <h2 class="text-2xl font-bold mb-4">Selesaikan Penggunaan</h2>

        <form action="{{ route('usages.update', $usage->id) }}" method="POST"
            class="bg-gray-800 p-6 rounded-xl shadow space-y-5">
            @csrf
            @method('PUT')

            <!-- Komputer -->
            <div>
                <label class="block mb-1 font-semibold">Komputer</label>
                <p class="mb-2">{{ $usage->computer->name }}</p>
                <input type="hidden" name="computer_id" value="{{ $usage->computer_id }}">
            </div>

            <!-- Nama Pengguna -->
            <div>
                <label for="user_name" class="block mb-1 font-semibold">Nama Pengguna</label>
                <input type="text" name="user_name" id="user_name"
                    value="{{ old('user_name', $usage->user_name) }}"
                    class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <!-- Waktu Mulai -->
            <div>
                <label class="block mb-1 font-semibold">Waktu Mulai</label>
                <p class="mb-2">{{ $usage->start_time }}</p>
                <input type="hidden" name="start_time" value="{{ $usage->start_time }}">
            </div>

            <!-- Waktu Selesai -->
            <div>
                <label for="end_time" class="block mb-1 font-semibold">Waktu Selesai</label>
                <input type="datetime-local" name="end_time" id="end_time"
                    class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-2">
                <a href="{{ route('usages.index') }}"
                    class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded shadow">Batal</a>
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded shadow">Selesai & Hitung</button>
            </div>

            <!-- Error -->
            @if ($errors->any())
                <div class="bg-red-600 text-white p-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>
    </div>
@endsection
