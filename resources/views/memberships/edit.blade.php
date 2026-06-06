@extends('layouts.app')

@section('content')

<div class="card-mayfit">

    <h3 class="mb-4">Edit membership</h3>

    <form action="{{ route('memberships.update', $memberships->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Member</label>
            <select name="member_id" class="form-control">
                <option value="">-- Pilih Member --</option>

                @foreach($members as $m)
                    <option value="{{ $m->id }}"
                        {{ $memberships->member_id == $m->id ? 'selected' : '' }}>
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
                    <option value="{{ $t->id }}"
                        {{ $memberships->trainer_id == $t->id ? 'selected' : '' }}>
                        {{ $t->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Paket</label>
            <select name="nama_paket" id="" class="form-control">
                <option value="">-- Pilih Paket --</option>
                <option value="Basic" {{ $memberships->nama_paket == 'Basic' ? 'selected' : '' }}>Basic</option>
                <option value="Premium" {{ $memberships->nama_paket == 'Premium' ? 'selected' : '' }}>Premium</option>
                <option value="VIP" {{ $memberships->nama_paket == 'VIP' ? 'selected' : '' }}>VIP</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Durasi</label>
            <input type="text" name="durasi" class="form-control" placeholder="Durasi (bulan)" value="{{ $memberships->durasi }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" placeholder="Harga" value="{{ $memberships->harga }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="Aktif" {{ $memberships->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ $memberships->status == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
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
