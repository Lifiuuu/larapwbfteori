@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <h3 class="page-title">Dashboard</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </nav>
</div>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Total Hewan</h4>
                <p class="card-description">Jumlah total hewan yang terdaftar</p>
                <h2 class="mb-0">150</h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Rekam Medis</h4>
                <p class="card-description">Total rekam medis bulan ini</p>
                <h2 class="mb-0">48</h2>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Card -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Selamat Datang di Purple Admin Laravel</h4>
                <p class="card-description">
                    Dashboard aplikasi manajemen klinik hewan
                </p>
                <p>
                    Sistem ini dirancang untuk membantu mengelola data hewan, pemilik, dan rekam medis dengan mudah dan efisien.
                    Gunakan menu navigasi di sebelah kiri untuk mengakses berbagai fitur yang tersedia.
                </p>
                <div class="mt-4">
                    <h5>Fitur Utama:</h5>
                    <ul>
                        <li>Manajemen data hewan dan pemilik</li>
                        <li>Pencatatan rekam medis</li>
                        <li>Riwayat tindakan dan terapi</li>
                        <li>Laporan dan statistik</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
