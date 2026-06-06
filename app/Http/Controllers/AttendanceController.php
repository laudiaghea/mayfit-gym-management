<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Member;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $attendances = Attendance::with('member')
            ->when($search, function ($query, $search) {
                $query->whereHas('member', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                })
                ->orWhere('tanggal_absensi', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('attendances.index', compact(
            'attendances',
            'search'
            ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = Member::all();

        return view('attendances.create', compact('members'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required',
            'tanggal_absensi'=> 'required',
        ]);

        Attendance::create([
            'member_id' => $request->member_id,
            'tanggal_absensi' => $request->tanggal_absensi,
        ]);

        return redirect()->route('attendances.index')->with('success','Data berhasil ditambahkan');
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
        $attendance = Attendance::findOrFail($id);
        $members = Member::all();

        return view('attendances.edit', compact('attendance','members'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'member_id'=> 'required',
            'tanggal_absensi'=> 'required',
        ]);

        $attendance = Attendance::findOrFail($id);

        $attendance->update([
            'member_id'=> $request->member_id,
            'tanggal_absensi'=> $request->tanggal_absensi,
        ]);

        return redirect()->route('attendances.index')->with('success','Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $attendance = Attendance::findOrFail($id);

        $attendance->delete();

        return redirect()->route('attendances.index')->with('success','Data berhasil dihapus');
    }
}
