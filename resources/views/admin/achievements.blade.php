@extends('admin.layouts.app')
@section('title', 'Achievements')
@section('content')
<div class="card card-cms p-4 border-0">
    <form action="{{ route('admin.achievements.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-3"><input type="file" name="photo" class="form-control" required></div>
            <div class="col-md-4"><input type="text" name="title_id" class="form-control" placeholder="Judul (ID)" required></div>
            <div class="col-md-4"><input type="text" name="title_en" class="form-control" placeholder="Judul (EN)" required></div>
            <div class="col-md-5"><textarea name="desc_id" class="form-control" placeholder="Deskripsi (ID)"></textarea></div>
            <div class="col-md-5"><textarea name="desc_en" class="form-control" placeholder="Deskripsi (EN)"></textarea></div>
            <div class="col-md-2"><button type="submit" class="btn btn-success w-100 h-100">Tambah</button></div>
        </div>
    </form>

    <table class="table table-dark table-striped">
        <thead><tr><th>Foto / Sertifikat</th><th>Judul (ID)</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($achievements as $ach)
            <tr>
                <td><img src="{{ asset('storage/'.$ach->photo) }}" width="120"></td>
                <td>{{ $ach->title_id }}</td>
                <<td>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-warning text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#editAchModal{{ $ach->id }}">Edit</button>
                        <form action="{{ route('admin.achievements.destroy', $ach->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger fw-bold">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@foreach($achievements as $ach)
<div class="modal fade" id="editAchModal{{ $ach->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-light border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-success">Edit Penghargaan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.achievements.update', $ach->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="small text-secondary">Judul (ID)</label><input type="text" name="title_id" class="form-control" value="{{ $ach->title_id }}" required></div>
                        <div class="col-md-6"><label class="small text-secondary">Judul (EN)</label><input type="text" name="title_en" class="form-control" value="{{ $ach->title_en }}" required></div>
                        <div class="col-md-6"><label class="small text-secondary">Deskripsi (ID)</label><textarea name="desc_id" class="form-control" required>{{ $ach->desc_id }}</textarea></div>
                        <div class="col-md-6"><label class="small text-secondary">Deskripsi (EN)</label><textarea name="desc_en" class="form-control" required>{{ $ach->desc_en }}</textarea></div>
                        <div class="col-12"><label class="small text-secondary">Ganti Foto Sertifikat (Opsional)</label><input type="file" name="photo" class="form-control"></div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection