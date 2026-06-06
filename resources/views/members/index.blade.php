@extends('layouts.app')

@section('content')

<div class="card-mayfit">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Members</h3>

        <a href="{{ route('members.create') }}" class="btn btn-danger">
            + Add Member
        </a>
    </div>

    <!-- SEARCH -->
    <form method="GET" action="{{ route('members.index') }}" class="mb-3 d-flex gap-2">

        <input type="text" name="search" class="form-control search-input" placeholder="Cari nama / umur / HP / gender..." value="{{ $search ?? '' }}">

        <button class="btn btn-danger">
            <i class="fa fa-search"></i>
        </button>

    </form>

    <div class="table-responsive">

        <table class="table table-dark table-hover align-middle">

            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Umur</th>
                    <th>Jenis Kelamin</th>
                    <th>HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($members as $member)
                <tr>

                    <td>{{ $member->nama }}</td>
                    <td>{{ $member->umur }}</td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ $member->jenis_kelamin }}
                        </span>
                    </td>
                    <td>{{ $member->nomor_hp }}</td>
                    <td style="max-width:200px;">
                        {{ Str::limit($member->alamat, 30) }}
                    </td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-warning">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('members.destroy', $member->id) }}" method="POST">

                            @csrf
                            @method('DELETE')

                           <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus member?')"> <i class="fa-solid fa-trash"></i> </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection
