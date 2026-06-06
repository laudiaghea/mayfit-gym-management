@extends('layouts.app')

@section('content')

<div class="card-mayfit">

    <h3 class="mb-4">Edit attendance</h3>

    <form action="{{ route('attendances.update', $attendances->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Member</label>
            <select name="member_id" class="form-control">
                <option value="">-- Pilih Member --</option>

                @foreach($members as $m)
                    <option value="{{ $m->id }}"
                        {{ $attendances->member_id == $m->id ? 'selected' : '' }}>
                        {{ $m->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Absensi</label>
            <input type="date" name="tanggal_absensi" class="form-control" value="{{ $attendances->tanggal_absensi }}">
        </div>

        <div class="d-flex gap-2 mt-4">

            <button type="submit" class="btn btn-danger w-50">
                <i class="fa fa-save me-1"></i> Simpan
            </button>

            <a href="{{ route('attendances.index') }}" class="btn btn-secondary w-50">
                 Batal
            </a>

        </div>

    </form>

</div>

@endsection
