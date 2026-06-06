@extends('layouts.app')

@section('content')

<div class="card-mayfit">

    <h3 class="mb-4">Edit Trainer</h3>

    <form action="{{ route('trainers.update', $trainer->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control"
                value="{{ $trainer->nama }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Spesialis</label>
            <input type="text" name="spesialis" class="form-control"
                value="{{ $trainer->spesialis }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="nomor_hp" class="form-control" value="{{ $trainer->nomor_hp }}">
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-danger w-50">
                <i class="fa fa-save me-1"></i> Update
            </button>

            <a href="{{ route('trainers.index') }}" class="btn btn-secondary w-50">
                 Batal
            </a>

        </div>
    </form>

</div>

@endsection
