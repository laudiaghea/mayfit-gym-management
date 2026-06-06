@extends('layouts.app')

@section('content')

<div class="card-mayfit">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">attendances</h3>

        <a href="{{ route('attendances.create') }}" class="btn btn-danger">
            + Add attendance
        </a>
    </div>

    <!-- SEARCH -->
    <form method="GET" action="{{ route('attendances.index') }}" class="mb-3 d-flex gap-2">

        <input type="text" name="search" class="form-control search-input" placeholder="Cari member / tanggal ..." value="{{ $search ?? '' }}">

        <button class="btn btn-danger">
            <i class="fa fa-search"></i>
        </button>

    </form>

    <div class="table-responsive">

        <table class="table table-dark table-hover align-middle">

            <thead>
                <tr>
                    <th>Member</th>
                    <th>Tanggal Absensi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($attendances as $attendance)
                <tr>

                    <td>{{ $attendance->member->nama }}</td>
                    <td>{{ $attendance->tanggal_absensi }}</td>

                    <td class="d-flex gap-2">
                        <a href="{{ route('attendances.edit', $attendance->id) }}" class="btn btn-sm btn-warning">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST">

                            @csrf
                            @method('DELETE')

                           <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus attendance?')"> <i class="fa-solid fa-trash"></i> </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection
