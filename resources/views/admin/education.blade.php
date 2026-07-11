@extends('admin.layouts.app')
@section('title', 'Education & Activities')
@section('content')
<div class="card card-cms p-4 mb-4 border-0">
    <h5 class="text-success mb-3">Update Data Edukasi</h5>
    <form action="{{ route('admin.education.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-4"><input type="text" name="campus_name" class="form-control" value="{{ $education->campus_name }}" placeholder="Nama Kampus"></div>
            <div class="col-md-3"><input type="text" name="gpa" class="form-control" value="{{ $education->gpa }}" placeholder="GPA"></div>
            <div class="col-md-6"><input type="text" name="major_id" class="form-control" value="{{ $education->major_id }}" placeholder="Jurusan (ID)"></div>
            <div class="col-md-6"><input type="text" name="major_en" class="form-control" value="{{ $education->major_en }}" placeholder="Jurusan (EN)"></div>
            <div class="col-md-6"><textarea name="desc_id" class="form-control" placeholder="Deskripsi (ID)">{{ $education->desc_id }}</textarea></div>
            <div class="col-md-6"><textarea name="desc_en" class="form-control" placeholder="Deskripsi (EN)">{{ $education->desc_en }}</textarea></div>
            <div class="col-12"><button type="submit" class="btn btn-success">Simpan Edukasi</button></div>
        </div>
    </form>
</div>

<div class="card card-cms p-4 border-0">
    <h5 class="text-success mb-3">Campus Activities (Carousel)</h5>
    <form action="{{ route('admin.activity.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-3"><input type="file" name="photo" class="form-control" required></div>
            <div class="col-md-2"><input type="text" name="title_id" class="form-control" placeholder="Judul (ID)" required></div>
            <div class="col-md-2"><input type="text" name="title_en" class="form-control" placeholder="Judul (EN)" required></div>
            <div class="col-md-2"><input type="text" name="desc_id" class="form-control" placeholder="Desc (ID)" required></div>
            <div class="col-md-2"><input type="text" name="desc_en" class="form-control" placeholder="Desc (EN)" required></div>
            <div class="col-md-1"><button type="submit" class="btn btn-primary w-100">+</button></div>
        </div>
    </form>
    
    <table class="table table-dark table-striped">
        <thead><tr><th>Foto</th><th>Judul (ID)</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($activities as $act)
            <tr>
                <td><img src="{{ asset('storage/'.$act->photo) }}" width="50"></td>
                <td>{{ $act->title_id }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-warning text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#editActivityModal{{ $act->id }}">Edit</button>
                        <form action="{{ route('admin.activity.destroy', $act->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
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

@foreach($activities as $act)
<div class="modal fade" id="editActivityModal{{ $act->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-light border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-success">Edit Aktivitas Kampus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.activity.update', $act->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="small text-secondary">Judul (ID)</label><input type="text" name="title_id" class="form-control" value="{{ $act->title_id }}" required></div>
                        <div class="col-md-6"><label class="small text-secondary">Judul (EN)</label><input type="text" name="title_en" class="form-control" value="{{ $act->title_en }}" required></div>
                        <div class="col-md-6"><label class="small text-secondary">Deskripsi (ID)</label><textarea name="desc_id" class="form-control" required>{{ $act->desc_id }}</textarea></div>
                        <div class="col-md-6"><label class="small text-secondary">Deskripsi (EN)</label><textarea name="desc_en" class="form-control" required>{{ $act->desc_en }}</textarea></div>
                        <div class="col-12"><label class="small text-secondary">Ganti Foto (Opsional, abaikan jika tidak ingin diganti)</label><input type="file" name="photo" class="form-control"></div>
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