<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trainer;

class TrainerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        $search = $request->search;

        $trainers = Trainer::when($search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('spesialis', 'like', "%{$search}%")
                    ->orWhere('nomor_hp', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('trainers.index', compact('trainers', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('trainers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'spesialis' => 'required',
            'nomor_hp' => 'required|min:12|max:15',
        ]);

        Trainer::create([
            'nama' => $request->nama,
            'spesialis'=> $request->spesialis,
            'nomor_hp' => $request->nomor_hp,
        ]);

        return redirect()->route('trainers.index')->with('success', 'Data trainer berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $trainer = Trainer::findOrFail($id);

        return view('trainers.edit', compact('trainer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'spesialis'=> 'required',
            'nomor_hp' => 'required|min:12|max:15',
        ]);

        $trainer = Trainer::findOrFail($id);

        $trainer->update([
            'nama' => $request->nama,
            'spesialis'=> $request->spesialis,
            'nomor_hp' => $request->nomor_hp,
        ]);

        return redirect()->route('trainers.index')->with('success', 'trainer berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $trainer = Trainer::findOrFail($id);
        $trainer->delete();

        return redirect()->route('trainers.index')->with('success', 'Trainer berhasil dihapus');
    }
}
