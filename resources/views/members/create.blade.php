@extends('layouts.app')

@section('content')

<div class="card-mayfit">

    <h3 class="mb-4">
        Tambah Member
    </h3>

    <form action="{{ route('members.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama">
        </div>

        <div class="mb-3">
            <label class="form-label">Umur</label>
            <input type="text" name="umur" class="form-control" placeholder="Masukkan umur">
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>

            <select name="jenis_kelamin" class="form-control">
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="nomor_hp" class="form-control" placeholder="Masukkan No HP">
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" placeholder="Masukkan alamat"></textarea>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-danger w-50">
                <i class="fa fa-save me-1"></i>Simpan
            </button>

            <a href="{{ route('members.index') }}" class="btn btn-secondary w-50">
                 Batal
            </a>
        </div>

    </form>

</div>

@endsection
