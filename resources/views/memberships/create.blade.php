@extends('layouts.app')

@section('content')

<div class="card-mayfit">

    <h3 class="mb-4">Tambah Membership</h3>

    <form action="{{ route('memberships.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Member</label>
            <select name="member_id" class="form-control">
                <option value="">-- Pilih Member --</option>

                @foreach($members as $m)
                    <option value="{{ $m->id }}">
                        {{ $m->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Trainer</label>
            <select name="trainer_id" class="form-control">
                <option value="">-- Pilih Trainer --</option>

                @foreach($trainers as $t)
                    <option value="{{ $t->id }}">
                        {{ $t->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Paket</label>
            <select name="nama_paket" id="" class="form-control">
                <option value="">-- Pilih Paket --</option>
                <option value="Basic">Basic</option>
                <option value="Premium">Premium</option>
                <option value="VIP">VIP</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Durasi</label>
            <input type="text" name="durasi" class="form-control" placeholder="Durasi (bulan)">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" placeholder="Harga">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>
        </div>

        <div class="d-flex gap-2 mt-4">

            <button type="submit" class="btn btn-danger w-50">
                <i class="fa fa-save me-1"></i> Simpan
            </button>

            <a href="{{ route('memberships.index') }}" class="btn btn-secondary w-50">
                 Batal
            </a>

        </div>

    </form>

</div>

@endsection
