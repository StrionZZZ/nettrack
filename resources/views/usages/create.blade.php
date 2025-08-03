@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto px-4">
        <h1 class="text-2xl font-bold text-white mb-6">Catat Penggunaan Komputer</h1>

        <form action="{{ route('usages.store') }}" method="POST"
            class="bg-gray-800 p-6 rounded-xl shadow space-y-5 text-white">
            @csrf

            <!-- Nama Pengguna -->
            <div>
                <label for="user_name" class="block mb-1 font-semibold">Nama Pengguna</label>
                <input type="text" name="user_name" id="user_name"
                    value="{{ old('user_name') }}"
                    class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <!-- Pilih Komputer -->
            <div>
                <label for="computer_id" class="block mb-1 font-semibold">Pilih Komputer</label>
                <select name="computer_id" id="computer_id"
                    class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
                    <option disabled selected>Pilih salah satu</option>
                    @foreach ($computers as $computer)
                        <option value="{{ $computer->id }}" {{ old('computer_id') == $computer->id ? 'selected' : '' }}>
                            {{ $computer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Waktu Mulai -->
            <div>
                <label for="start_time" class="block mb-1 font-semibold">Waktu Mulai</label>
                <input type="datetime-local" name="start_time" id="start_time"
                    value="{{ old('start_time') }}"
                    class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-2">
                <a href="{{ route('usages.index') }}"
                    class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded shadow">Batal</a>
                <button type="submit"
                    class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded shadow">Catat</button>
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
