@extends('layouts.app')

@section('content')

<div class="card-mayfit">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Trainers</h3>

        <a href="{{ route('trainers.create') }}" class="btn btn-danger">
            + Add trainer
        </a>
    </div>

    <!-- SEARCH -->
    <form method="GET" action="{{ route('trainers.index') }}" class="mb-3 d-flex gap-2">

        <input type="text" name="search" class="form-control search-input" placeholder="Cari nama / spesialis / HP ..." value="{{ $search ?? '' }}">

        <button class="btn btn-danger">
            <i class="fa fa-search"></i>
        </button>

    </form>

    <div class="table-responsive">

        <table class="table table-dark table-hover align-middle">

            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Spesialis</th>
                    <th>No HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($trainers as $trainer)
                <tr>

                    <td>{{ $trainer->nama }}</td>
                    <td>{{ $trainer->spesialis }}</td>
                    <td>{{ $trainer->nomor_hp }}</td>

                    <td class="d-flex gap-2">
                        <a href="{{ route('trainers.edit', $trainer->id) }}" class="btn btn-sm btn-warning">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('trainers.destroy', $trainer->id) }}" method="POST">

                            @csrf
                            @method('DELETE')

                           <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus trainer?')"> <i class="fa-solid fa-trash"></i> </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection
