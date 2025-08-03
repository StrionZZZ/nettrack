@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <h1 class="text-3xl font-bold text-white mb-6">Daftar Komputer</h1>

    @if (session('success'))
        <div class="bg-green-600 text-white px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-end mb-4">
        <a href="{{ route('computers.create') }}"
            class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-5 py-2 rounded shadow">
            + Tambah Komputer
        </a>
    </div>

    <div class="overflow-auto bg-gray-800 rounded-xl shadow">
        <table class="min-w-full text-sm text-white">
            <thead class="bg-gray-700 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 text-left">Nama</th>
                    <th class="px-4 py-3 text-left">Gambar</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($computers as $computer)
                    <tr class="border-t border-gray-700 hover:bg-gray-700">
                        <td class="px-4 py-3 font-medium">{{ $computer->name }}</td>
                        <td class="px-4 py-3">
                            @if ($computer->image_path)
                                <img src="{{ asset('storage/' . $computer->image_path) }}" alt="Gambar"
                                    class="w-16 h-16 object-cover rounded border border-gray-600">
                            @else
                                <span class="text-gray-400 italic">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span
                                class="px-2 py-1 rounded text-xs font-semibold
                                    {{ $computer->status === 'digunakan' ? 'bg-red-600 text-white' : 'bg-green-600 text-white' }}">
                                {{ ucfirst($computer->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 space-x-2">
                            <a href="{{ route('computers.edit', $computer->id) }}"
                                class="inline-block bg-yellow-500 hover:bg-yellow-400 text-white px-3 py-1 rounded text-xs">
                                Edit
                            </a>

                            <form action="{{ route('computers.destroy', $computer->id) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin ingin menghapus komputer ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded text-xs">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-400">Belum ada data komputer.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
