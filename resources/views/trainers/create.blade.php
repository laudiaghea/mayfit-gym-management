@extends('layouts.app')

@section('content')

<div class="card-mayfit">

    <h3 class="mb-4">
        Tambah Trainer
    </h3>

    <form action="{{ route('trainers.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama">
        </div>

        <div class="mb-3">
            <label class="form-label">Spesialis</label>
            <input type="text" name="spesialis" class="form-control" placeholder="Masukkan spesialis">
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="nomor_hp" class="form-control" placeholder="Masukkan No HP">
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-danger w-50">
                <i class="fa fa-save me-1"></i>Simpan
            </button>

            <a href="{{ route('trainers.index') }}" class="btn btn-secondary w-50">
                 Batal
            </a>
        </div>

    </form>

</div>

@endsection
