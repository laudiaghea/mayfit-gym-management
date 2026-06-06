<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Membership;
use App\Models\Trainer;
use App\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembers = Member::count();

        $totalTrainers = Trainer::count();

        $activeMembership = Membership::where('status', 'Aktif')->count();

        $attendanceToday = Attendance::whereDate('tanggal_absensi', today())->count();

        return view('dashboard.index', compact('totalMembers', 'totalTrainers', 'activeMembership','attendanceToday'));
    }
}
