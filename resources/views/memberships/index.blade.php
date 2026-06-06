@extends('layouts.app')

@section('content')

<div class="card-mayfit">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Memberships</h3>

        <a href="{{ route('memberships.create') }}" class="btn btn-danger">
            + Add Memberships
        </a>
    </div>

    <!-- SEARCH -->
    <form method="GET" action="{{ route('memberships.index') }}" class="mb-3 d-flex gap-2">

        <input type="text" name="search" class="form-control search-input" placeholder="Cari member / membership / paket ..." value="{{ $search ?? '' }}">

        <button class="btn btn-danger">
            <i class="fa fa-search"></i>
        </button>

    </form>

    <div class="table-responsive">

        <table class="table table-dark table-hover align-middle">

            <thead>
                <tr>
                    <th>Member</th>
                    <th>Trainer</th>
                    <th>Paket</th>
                    <th>Durasi</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($memberships as $membership)
                <tr>

                    <td>{{ $membership->member->nama }}</td>
                    <td>{{ $membership->trainer->nama }}</td>
                    <td>{{ $membership->nama_paket }}</td>
                    <td>{{ $membership->durasi }}</td>
                    <td>Rp {{ number_format($membership->harga,0,',','.') }}</td>
                    <td>
                        @if ($membership->status == 'Aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    </td>

                    <td class="d-flex gap-2">
                        <a href="{{ route('memberships.edit', $membership->id) }}" class="btn btn-sm btn-warning">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('memberships.destroy', $membership->id) }}" method="POST">

                            @csrf
                            @method('DELETE')

                           <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus membership?')"> <i class="fa-solid fa-trash"></i> </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection
