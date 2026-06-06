@extends('layouts.app')

@section('content')

<div class="card-mayfit">

    <h3 class="mb-4">Edit Member</h3>

    <form action="{{ route('members.update', $member->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control"
                value="{{ $member->nama }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Umur</label>
            <input type="text" name="umur" class="form-control"
                value="{{ $member->umur }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>

            <select name="jenis_kelamin" class="form-select">

                <option value="Laki-laki"
                    {{ $member->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                    Laki-laki
                </option>

                <option value="Perempuan"
                    {{ $member->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                    Perempuan
                </option>

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="nomor_hp" class="form-control" value="{{ $member->nomor_hp }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control">{{ $member->alamat }}</textarea>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-danger w-50">
                <i class="fa fa-save me-1"></i> Update
            </button>

            <a href="{{ route('members.index') }}" class="btn btn-secondary w-50">
                 Batal
            </a>

        </div>
    </form>

</div>

@endsection
