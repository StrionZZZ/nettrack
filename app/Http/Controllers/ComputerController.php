<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use App\Models\Usage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComputerController extends Controller
{
    public function index()
    {
        $computers = Computer::all()->map(function ($computer) {
            // Update status komputer berdasarkan data usage
            $isInUse = Usage::where('computer_id', $computer->id)
                ->whereNull('end_time')
                ->exists();

            $computer->status = $isInUse ? 'digunakan' : 'tersedia';
            return $computer;
        });

        return view('computers.index', compact('computers'));
    }

    public function create()
    {
        return view('computers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = [
            'name' => $request->name,
            'status' => 'available' // default
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images/computers', 'public');
            $data['image_path'] = $path;
        }

        Computer::create($data);

        return redirect()->route('computers.index')->with('success', 'Komputer berhasil ditambahkan');
    }

    public function edit(Computer $computer)
    {
        return view('computers.edit', compact('computer'));
    }

    public function update(Request $request, Computer $computer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $request->name
        ];

        if ($request->hasFile('image')) {
            if ($computer->image_path && Storage::disk('public')->exists($computer->image_path)) {
                Storage::disk('public')->delete($computer->image_path);
            }

            $path = $request->file('image')->store('images/computers', 'public');
            $data['image_path'] = $path;
        }

        $computer->update($data);

        return redirect()->route('computers.index')->with('success', 'Komputer berhasil diperbarui');
    }

    public function destroy(Computer $computer)
    {
        if ($computer->image_path && Storage::disk('public')->exists($computer->image_path)) {
            Storage::disk('public')->delete($computer->image_path);
        }

        $computer->delete();

        return redirect()->route('computers.index')->with('success', 'Komputer berhasil dihapus');
    }
}
