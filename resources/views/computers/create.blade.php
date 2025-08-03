@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <h2 class="text-2xl font-bold text-white mb-4">Tambah Komputer</h2>

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="bg-red-600 text-white p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="bg-green-600 text-white p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('computers.store') }}" enctype="multipart/form-data" class="bg-gray-800 p-6 rounded-lg shadow">
        @csrf

        <div class="mb-4">
            <label for="name" class="block text-gray-300 font-semibold mb-1">Nama Komputer</label>
            <input type="text" name="name" id="name"
                class="w-full px-4 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                value="{{ old('name') }}" required>
        </div>

        <div class="mb-4">
            <label for="image" class="block text-gray-300 font-semibold mb-1">Foto Komputer (opsional)</label>
            <input type="file" name="image" id="image" accept="image/*"
                class="w-full px-3 py-2 text-white bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('computers.index') }}" class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
