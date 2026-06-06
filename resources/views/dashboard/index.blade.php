@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col-md-3 mb-4">
        <div class="card-mayfit">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <p class="label">Total Members</p>
                    <h1 class="number">{{ $totalMembers }}</h1>
                </div>

                <div class="icon-box">
                    <i class="fa-solid fa-users"></i>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card-mayfit">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <p class="label">Total Trainers</p>
                    <h1 class="number">{{ $totalTrainers}}</h1>

                </div>

                <div class="icon-box">
                    <i class="fa-solid fa-dumbbell"></i>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card-mayfit">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <p class="label">Active Membership</p>
                    <h1 class="number">{{ $activeMembership }}</h1>

                </div>

                <div class="icon-box">
                    <i class="fa-solid fa-id-card"></i>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card-mayfit">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <p class="label">Attendance Today</p>
                    <h1 class="number">{{ $attendanceToday }}</h1>

                </div>

                <div class="icon-box">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection
