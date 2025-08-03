<?php

namespace App\Http\Controllers;

use App\Models\Usage;
use App\Models\Computer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class UsageController extends Controller
{
    public function index(Request $request)
    {
        $query = Usage::with('computer');

        if ($request->filled('user_name')) {
            $query->where('user_name', 'like', '%' . $request->user_name . '%');
        }

        if ($request->filled('computer_name')) {
            $query->whereHas('computer', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->computer_name . '%');
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('start_time', $request->date);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereNull('end_time');
            } elseif ($request->status === 'finished') {
                $query->whereNotNull('end_time');
            }
        }

        $usages = $query->latest()->get();

        return view('usages.index', compact('usages'));
    }

    public function create()
    {
        $computers = Computer::all();
        return view('usages.create', compact('computers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'computer_id' => 'required|exists:computers,id',
            'user_name' => 'required|string|max:255',
            'start_time' => 'required|date',
        ]);

        $isActive = Usage::where('computer_id', $request->computer_id)
            ->whereNull('end_time')
            ->exists();

        if ($isActive) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['computer_id' => 'Komputer ini sedang digunakan dan belum selesai.']);
        }

        Usage::create([
            'computer_id' => $request->computer_id,
            'user_name' => $request->user_name, // ✅ Pakai inputan, bukan dari auth()
            'start_time' => $request->start_time,
            'end_time' => null,
        ]);

        return redirect()->route('usages.index')->with('success', 'Penggunaan berhasil dicatat');
    }

    public function edit(Usage $usage)
    {
        $computers = Computer::all();
        return view('usages.edit', compact('usage', 'computers'));
    }

    public function update(Request $request, Usage $usage)
    {
        $request->validate([
            'computer_id' => 'required|exists:computers,id',
            'user_name' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
        ]);

        $usage->update($request->all());

        if ($request->end_time) {
            $start = new Carbon($request->start_time);
            $end = new Carbon($request->end_time);
            $durationInMinutes = $start->diffInMinutes($end);

            $ratePerMinute = 100;
            $totalCost = $durationInMinutes * $ratePerMinute;

            $usage->total_cost = $totalCost;
            $usage->save();
        }

        return redirect()->route('usages.index')->with('success', 'Penggunaan berhasil diperbarui dan dihitung');
    }

    public function destroy(Usage $usage)
    {
        $usage->delete();
        return redirect()->route('usages.index')->with('success', 'Penggunaan berhasil dihapus');
    }
}
