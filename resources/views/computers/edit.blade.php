@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <h1 class="text-2xl font-bold text-white mb-6">Edit Data Komputer</h1>

    <form action="{{ route('computers.update', $computer->id) }}" method="POST" enctype="multipart/form-data"
        class="bg-gray-800 p-6 rounded-xl shadow space-y-5 text-white">
        @csrf
        @method('PUT')

        {{-- Nama Komputer --}}
        <div>
            <label for="name" class="block mb-1 font-semibold">Nama Komputer</label>
            <input type="text" name="name" id="name"
                value="{{ old('name', $computer->name) }}"
                class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-white"
                required>
        </div>

        {{-- Gambar --}}
        <div>
            <label for="image" class="block mb-1 font-semibold">Ganti Gambar (opsional)</label>
            <input type="file" name="image" id="image"
                class="w-full text-white file:bg-blue-600 file:border-none file:px-4 file:py-2 file:rounded file:text-white file:cursor-pointer bg-gray-700 rounded border border-gray-600">
            @if ($computer->image_path)
                <p class="mt-2 text-sm text-gray-400">Gambar saat ini:</p>
                <img src="{{ asset('storage/' . $computer->image_path) }}" alt="Gambar Komputer"
                    class="mt-1 w-32 h-32 object-cover rounded border border-gray-600">
            @endif
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end space-x-2">
            <a href="{{ route('computers.index') }}"
                class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded shadow">Batal</a>
            <button type="submit"
                class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded shadow">Perbarui</button>
        </div>

        {{-- Validasi --}}
        @if ($errors->any())
            <div class="bg-red-600 text-white p-3 rounded">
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
