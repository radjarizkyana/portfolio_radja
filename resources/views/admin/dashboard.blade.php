@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card card-cms p-4 border-0">
            <h4 class="text-light fw-bold mb-1">Welcome back, {{ Auth::user()->name }}!</h4>
            <p class="text-light mb-0">Kelola seluruh konten portofolio Anda dari panel ini. Perubahan akan langsung tersinkronisasi ke website utama.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-cms p-4 text-center">
            <i class="fa-solid fa-briefcase fs-1 mb-3" style="color: var(--accent-brown);"></i>
            <h3 class="text-light fw-bold">Manajemen Proyek</h3>
            <p class="text-light small mb-3">Atur studi kasus dan pengalaman kerja terbaru Anda.</p>
            <button class="btn btn-sm w-100" style="background-color: var(--dark-bg); color: var(--text-main); border: 1px solid var(--dark-border);">Kelola Sekarang</button>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-cms p-4 text-center">
            <i class="fa-solid fa-user-pen fs-1 mb-3" style="color: var(--accent-green);"></i>
            <h3 class="text-light fw-bold">Profil Personal</h3>
            <p class="text-light small mb-3">Perbarui biografi, CV, keahlian teknis, dan tautan sosial media.</p>
            <button class="btn btn-sm w-100" style="background-color: var(--dark-bg); color: var(--text-main); border: 1px solid var(--dark-border);">Kelola Sekarang</button>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-cms p-4 text-center">
            <i class="fa-solid fa-earth-americas fs-1 mb-3 text-info"></i>
            <h3 class="text-light fw-bold">Multi-Bahasa</h3>
            <p class="text-light small mb-3">Sistem portofolio Anda sudah mendukung Bahasa Indonesia & Inggris.</p>
            <span class="badge bg-success py-2 w-100">Sistem Aktif</span>
        </div>
    </div>
</div>
@endsection