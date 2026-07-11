@extends('admin.layouts.app')
@section('title', 'Experiences (Projects & Work)')
@section('content')
    <div class="card card-cms p-4 border-0">

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Gagal Menyimpan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <form action="{{ route('admin.experiences.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
            @csrf
            <div class="row g-3">
                <div class="col-md-2">
                    <select name="type" class="form-select" required>
                    <option value="project">Project</option>
                    <option value="work">Work</option>
                </select>
            </div>
            <div class="col-md-3"><input type="file" name="photo" class="form-control" required></div>
            <div class="col-md-2"><input type="text" name="title_id" class="form-control" placeholder="Judul (ID)" required></div>
            <div class="col-md-2"><input type="text" name="title_en" class="form-control" placeholder="Judul (EN)" required></div>
            <div class="col-md-3"><input type="text" name="project_link" class="form-control" placeholder="Link (Opsional)"></div>
            <div class="col-md-5"><textarea name="desc_id" class="form-control" placeholder="Deskripsi (ID)"></textarea></div>
            <div class="col-md-5"><textarea name="desc_en" class="form-control" placeholder="Deskripsi (EN)"></textarea></div>
            <div class="col-md-2"><button type="submit" class="btn btn-success w-100 h-100">Tambah</button></div>
        </div>
    </form>

    <table class="table table-dark table-striped">
        <thead><tr><th>Tipe</th><th>Foto</th><th>Judul</th><th>Link</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($experiences as $exp)
            <tr>
                <td><span class="badge bg-secondary">{{ strtoupper($exp->type) }}</span></td>
                <td><img src="{{ asset('storage/'.$exp->photo) }}" width="80"></td>
                <td>{{ $exp->title_id }}</td>
                <td>{{ $exp->project_link ?? '-' }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-warning text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#editExpModal{{ $exp->id }}">Edit</button>
                        <form action="{{ route('admin.experiences.destroy', $exp->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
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

@foreach($experiences as $exp)
<div class="modal fade" id="editExpModal{{ $exp->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-light border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-success">Edit Experience</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.experiences.update', $exp->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="small text-secondary">Tipe</label>
                            <select name="type" class="form-select" required>
                                <option value="project" {{ $exp->type == 'project' ? 'selected' : '' }}>Project</option>
                                <option value="work" {{ $exp->type == 'work' ? 'selected' : '' }}>Work</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="small text-secondary">Judul (ID)</label><input type="text" name="title_id" class="form-control" value="{{ $exp->title_id }}" required></div>
                        <div class="col-md-6"><label class="small text-secondary">Judul (EN)</label><input type="text" name="title_en" class="form-control" value="{{ $exp->title_en }}" required></div>
                        <div class="col-md-12"><label class="small text-secondary">Link (Opsional)</label><input type="text" name="project_link" class="form-control" value="{{ $exp->project_link }}"></div>
                        <div class="col-md-6"><label class="small text-secondary">Deskripsi (ID)</label><textarea name="desc_id" class="form-control" required>{{ $exp->desc_id }}</textarea></div>
                        <div class="col-md-6"><label class="small text-secondary">Deskripsi (EN)</label><textarea name="desc_en" class="form-control" required>{{ $exp->desc_en }}</textarea></div>
                        <div class="col-12"><label class="small text-secondary">Ganti Foto (Opsional)</label><input type="file" name="photo" class="form-control"></div>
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