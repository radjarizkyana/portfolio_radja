@extends('admin.layouts.app')

@section('title', 'Kelola Profile & About')

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card card-cms p-4 border-0">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h5 class="fw-bold mb-4 text-success border-bottom border-secondary pb-2">Informasi Dasar & Kontak</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small text-secondary">Nama Lengkap</label>
                        <input type="text" name="full_name" class="form-control" value="{{ $profile->full_name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-secondary">Nama Panggilan (Navbar)</label>
                        <input type="text" name="nickname" class="form-control" value="{{ $profile->nickname }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-secondary">Email Utama</label>
                        <input type="email" name="email" class="form-control" value="{{ $profile->email }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-secondary">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ $profile->phone }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-secondary">Nomor WhatsApp (Cth: 62812...)</label>
                        <input type="text" name="whatsapp_number" class="form-control" value="{{ $profile->whatsapp_number }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-secondary">Link LinkedIn</label>
                        <input type="text" name="linkedin_link" class="form-control" value="{{ $profile->linkedin_link }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-secondary">Link Github</label>
                        <input type="text" name="github_link" class="form-control" value="{{ $profile->github_link }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-secondary">Link CV (Google Drive)</label>
                        <input type="text" name="cv_link" class="form-control" value="{{ $profile->cv_link }}">
                    </div>
                </div>

                <h5 class="fw-bold mb-4 text-success border-bottom border-secondary pb-2">Section Home (Multi-Bahasa)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small text-secondary">Headline (ID)</label>
                        <input type="text" name="headline_id" class="form-control" value="{{ $profile->headline_id }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-secondary">Headline (EN)</label>
                        <input type="text" name="headline_en" class="form-control" value="{{ $profile->headline_en }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-secondary">Role (ID) - Pisahkan dengan koma</label>
                        <input type="text" name="roles_id" class="form-control" value="{{ implode(', ', $profile->roles_id) }}" placeholder="Web Developer, UI/UX Designer">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-secondary">Role (EN) - Pisahkan dengan koma</label>
                        <input type="text" name="roles_en" class="form-control" value="{{ implode(', ', $profile->roles_en) }}">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small text-secondary">Upload Foto Profil Baru (Kosongkan jika tidak diganti)</label>
                        <input type="file" name="photo_profile" class="form-control" accept="image/*">
                    </div>
                </div>

                <h5 class="fw-bold mb-4 text-success border-bottom border-secondary pb-2">Section About (Keahlian & Deskripsi)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <label class="form-label small text-secondary">Technical Skills - Pisahkan dengan koma</label>
                        <input type="text" name="tech_skills" class="form-control" value="{{ implode(', ', $profile->tech_skills) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-secondary">Soft Skills (ID) - Pisahkan dengan koma</label>
                        <input type="text" name="soft_skills_id" class="form-control" value="{{ implode(', ', $profile->soft_skills_id) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-secondary">Soft Skills (EN) - Pisahkan dengan koma</label>
                        <input type="text" name="soft_skills_en" class="form-control" value="{{ implode(', ', $profile->soft_skills_en) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-secondary">Deskripsi About (ID)</label>
                        <textarea name="about_desc_id" class="form-control" rows="4">{{ $profile->about_desc_id }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-secondary">Deskripsi About (EN)</label>
                        <textarea name="about_desc_en" class="form-control" rows="4">{{ $profile->about_desc_en }}</textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small text-secondary">Upload Foto About Baru (Kosongkan jika tidak diganti)</label>
                        <input type="file" name="photo_about" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-success px-4" style="background-color: var(--accent-green); color: var(--dark-bg); border: none; font-weight: 600;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection