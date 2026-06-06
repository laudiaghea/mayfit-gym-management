<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Membership;
use App\Models\Trainer;
use App\Models\Member;

class MembershipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $memberships = Membership::with(['member', 'trainer'])
            ->when($search, function ($query, $search) {
                $query->where('nama_paket','like','%'.$search.'%')
                ->orWhere('status','like','%'.$search.'%')
                ->orWhereHas('member', function ($query) use ($search) {
                    $query->where('nama','like','%'.$search.'%');
                })
                ->orWhereHas('trainer', function ($query) use ($search) {
                    $query->where('nama','like','%'.$search.'%');
                });
            })
            ->orderBy('created_at','desc')
            ->get();

            return view('memberships.index', compact('memberships', 'search'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = Member::all();
        $trainers = Trainer::all();

        return view('memberships.create', compact('members','trainers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'member_id'=> 'required',
            'trainer_id'=> 'required',
            'nama_paket'=> 'required',
            'durasi'=> 'required',
            'harga'=> 'required|numeric',
            'status'=> 'required',
        ]);

        Membership::create([
            'member_id' => $request->member_id,
            'trainer_id' => $request->trainer_id,
            'nama_paket'=> $request->nama_paket,
            'durasi' => $request->durasi,
            'harga'=> $request->harga,
            'status'=> $request->status,
        ]);

        return redirect()->route('memberships.index')->with('success','Data berhasil ditambahkan');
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
        $members = Member::all();
        $trainers = Trainer::all();
        $memberships = Membership::findOrFail( $id );

        return view('memberships.edit', compact('members','trainers','memberships'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'member_id'=> 'required',
            'trainer_id'=> 'required',
            'nama_paket'=> 'required',
            'durasi'=> 'required',
            'harga'=> 'required|numeric',
            'status'=> 'required',
        ]);

        $memberships = Membership::findOrFail( $id );

        $memberships->update([
            'member_id' => $request->member_id,
            'trainer_id' => $request->trainer_id,
            'nama_paket'=> $request->nama_paket,
            'durasi' => $request->durasi,
            'harga'=> $request->harga,
            'status'=> $request->status,
        ]);

    return redirect()->route('memberships.index')->with('success','Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $memberships = Membership::findOrFail( $id );
        $memberships->delete();
        return redirect()->route('memberships.index')->with('success','Data berhasil dihapus');
    }
}
