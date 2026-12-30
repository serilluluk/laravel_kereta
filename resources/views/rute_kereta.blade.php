@extends('layouts.app')

@section('content')
<div class="container">
    <h2>CRUD Rute Kereta</h2>

    <!-- Search Bar -->
    <form action="{{ route('rute_kereta.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Cari nama stasiun atau nama kereta" name="search" value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit">Cari</button>
        </div>
    </form>

    <!-- Alert Container -->
    <div id="alertContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 11">
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
    </div>
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">
        Tambah Rute Kereta
    </button>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Kereta</th>
                <th>Nama Stasiun</th>
                <th>Waktu Keberangkatan</th>
                <th>Waktu Kedatangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rute_kereta as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->kereta->nama_kereta }}</td>
                <td>{{ $item->stasiun->nama_stasiun }}</td>
                <td>{{ \Carbon\Carbon::parse($item->waktu_keberangkatan)->format('Y-m-d H:i') }}</td>
                <td>{{ \Carbon\Carbon::parse($item->waktu_kedatangan)->format('Y-m-d H:i') }}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                        Edit
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->id }}">
                        Hapus
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createModalLabel">Tambah Rute Kereta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('rute_kereta.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="kereta_id">Nama Kereta</label>
                        <select class="form-control" id="kereta_id" name="kereta_id" required>
                            @foreach ($kereta as $keretaItem)
                            <option value="{{ $keretaItem->id }}">{{ $keretaItem->nama_kereta }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="kereta_id">Nama Stasiun</label>
                        <select class="form-control" id="stasiun_id" name="stasiun_id" required>
                            @foreach ($stasiun as $stasiunItem)
                            <option value="{{ $stasiunItem->id }}">{{ $stasiunItem->nama_stasiun }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                            <label for="waktu_keberangkatan">Waktu Keberangkatan</label>
                            <input type="datetime-local" class="form-control" id="waktu_keberangkatan" name="waktu_keberangkatan" required>
                        </div>
                        <div class="form-group">
                            <label for="waktu_kedatangan">Waktu Kedatangan</label>
                            <input type="datetime-local" class="form-control" id="waktu_kedatangan" name="waktu_kedatangan" required>
                        </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

@foreach ($rute_kereta as $item)
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel{{ $item->id }}">Edit Rute Kereta: {{ $item->nama_stasiun }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('rute_kereta.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="edit_kereta_id">Nama Kereta</label>
                        <select class="form-control" id="edit_kereta_id" name="kereta_id">
                            <option value="">-- Pilih Kereta --</option>
                            @foreach ($kereta as $keretaItem)
                            <option value="{{ $keretaItem->id }}" {{ $item->kereta_id == $keretaItem->id ? 'selected' : '' }}>
                                {{ $keretaItem->nama_kereta }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                     <div class="form-group">
                        <label for="edit_stasiun_id">Nama Stasiun</label>
                        <select class="form-control" id="edit_stasiun_id" name="stasiun_id">
                            <option value="">-- Pilih Stasiun --</option>
                            @foreach ($stasiun as $stasiunItem)
                            <option value="{{ $stasiunItem->id }}" {{ $item->stasiun_id == $stasiunItem->id ? 'selected' : '' }}>
                                {{ $stasiunItem->nama_stasiun }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                      <div class="form-group">
                        <label for="waktu_keberangkatan">Waktu Keberangkatan</label>
                        <input type="datetime-local" class="form-control" id="waktu_keberangkatan" name="waktu_keberangkatan" value="{{ \Carbon\Carbon::parse($item->waktu_keberangkatan)->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="waktu_kedatangan">Waktu Kedatangan</label>
                        <input type="datetime-local" class="form-control" id="waktu_kedatangan" name="waktu_kedatangan" value="{{ \Carbon\Carbon::parse($item->waktu_kedatangan)->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach


@foreach ($rute_kereta as $item)
<div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel{{ $item->id }}">Hapus Rute Kereta: {{ $item->nama_stasiun }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus rute kereta ini?</p>
            </div>
            <div class="modal-footer">
                <form action="{{ route('rute_kereta.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection
