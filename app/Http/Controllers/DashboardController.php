<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Computer;
use App\Models\Usage;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $totalUsersToday = User::whereDate('created_at', $today)->count();

        // Hitung total pendapatan berdasarkan durasi penggunaan yang sudah selesai
        $usages = Usage::whereNotNull('end_time')->get();
        $ratePerMinute = 100; // Tarif per menit (Rp 100)
        $totalRevenue = 0;

        foreach ($usages as $usage) {
            $start = Carbon::parse($usage->start_time);
            $end = Carbon::parse($usage->end_time);
            $durationInMinutes = $start->diffInMinutes($end);
            $totalRevenue += $durationInMinutes * $ratePerMinute;
        }

        // Hitung jumlah komputer yang sedang aktif (digunakan dan belum selesai)
        $activeComputerIds = Usage::whereNull('end_time')->pluck('computer_id')->unique();
        $activeComputers = $activeComputerIds->count();

        return view('dashboard', [
            'totalUsersToday' => $totalUsersToday,
            'totalRevenue' => $totalRevenue,
            'activeComputers' => $activeComputers,
        ]);
    }
}
