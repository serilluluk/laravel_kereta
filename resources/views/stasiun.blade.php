@extends('layouts.app')

@section('content')
<div class="container">
    <h2>CRUD Stasiun</h2>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">
        Tambah Stasiun
    </button>

    <!-- Table to display Stasiun data -->
    <table class="table table-striped">
        <!-- Table header -->
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Stasiun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <!-- Table body -->
        <tbody>
            <!-- Loop through $kereta -->
            @foreach ($stasiun as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_stasiun }}</td>
                <td>
                    <!-- Edit Button -->
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                        Edit
                    </button>
                    <!-- Delete Button -->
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
                <h5 class="modal-title" id="createModalLabel">Tambah Stasiun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Form untuk tambah stasiun -->
                <form action="{{ route('stasiun.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="nama_stasiun">Nama Stasiun</label>
                        <input type="text" class="form-control" id="nama_stasiun" name="nama_stasiun" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modals -->
@foreach ($stasiun as $item)
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel{{ $item->id }}">Edit Stasiun: {{ $item->nama_stasiun}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Form untuk edit kereta -->
                <form action="{{ route('stasiun.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="edit_nama_stasiun">Nama Stasiun</label>
                        <input type="text" class="form-control" id="edit_nama_stasiun" name="nama_stasiun" value="{{ $item->nama_stasiun }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Delete Modals -->
@foreach ($stasiun as $item)
<div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel{{ $item->id }}">Hapus stasiun: {{ $item->nama_stasiun }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus stasiun ini?</p>
            </div>
            <div class="modal-footer">
                <!-- Form untuk delete kereta -->
                <form action="{{ route('stasiun.destroy', $item->id) }}" method="POST">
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

<!-- Bootstrap Toasts -->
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

@endsection
