@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-white mb-6">Riwayat Penggunaan Komputer</h1>

        @if (session('success'))
            <div class="bg-green-600 text-white px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-gray-800 p-4 rounded mb-6 shadow">
            <form method="GET" action="{{ route('usages.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 text-sm">
                <input type="text" name="user_name" value="{{ request('user_name') }}"
                    class="rounded p-2 bg-gray-700 text-white" placeholder="Nama Pengguna">
                <input type="text" name="computer_name" value="{{ request('computer_name') }}"
                    class="rounded p-2 bg-gray-700 text-white" placeholder="Nama Komputer">
                <input type="date" name="date" value="{{ request('date') }}" class="rounded p-2 bg-gray-700 text-white">
                <select name="status" class="rounded p-2 bg-gray-700 text-white">
                    <option value="">-- Status --</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="finished" {{ request('status') == 'finished' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded shadow">Filter</button>
            </form>
        </div>

        <div class="flex justify-end mb-4">
            <a href="{{ route('usages.create') }}"
                class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-5 py-2 rounded shadow">
                + Catat Penggunaan
            </a>
        </div>

        <div class="overflow-auto bg-gray-800 rounded-xl shadow">
            <table class="min-w-full text-sm text-white">
                <thead class="bg-gray-700 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama Pengguna</th>
                        <th class="px-4 py-3 text-left">Komputer</th>
                        <th class="px-4 py-3 text-left">Waktu Mulai</th>
                        <th class="px-4 py-3 text-left">Waktu Selesai</th>
                        <th class="px-4 py-3 text-left">Biaya</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usages as $usage)
                        <tr class="border-t border-gray-700 hover:bg-gray-700">
                            <td class="px-4 py-3">{{ $usage->user_name }}</td>
                            <td class="px-4 py-3">{{ $usage->computer->name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ \Carbon\Carbon::parse($usage->start_time)->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                {{ $usage->end_time ? \Carbon\Carbon::parse($usage->end_time)->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $usage->total_cost ? 'Rp' . number_format($usage->total_cost, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-4 py-3 space-x-2">
                                @if (!$usage->end_time)
                                    <a href="{{ route('usages.edit', $usage->id) }}"
                                        class="bg-green-600 hover:bg-green-500 text-white px-3 py-1 rounded text-xs">Selesai</a>
                                @endif
                                <form action="{{ route('usages.destroy', $usage->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded text-xs">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum ada data penggunaan.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
@endsection