# Purple Admin Layout - Quick Start Guide

## File yang Dibuat

### 1. Assets
- `public/assets/css/purple-admin.css` - Stylesheet minimal untuk layout
- `public/assets/js/purple-admin.js` - JavaScript untuk sidebar toggle

### 2. Layout Components
- `resources/views/layouts/app.blade.php` - Master layout
- `resources/views/layouts/partials/navbar.blade.php` - Top navigation
- `resources/views/layouts/partials/sidebar.blade.php` - Side menu
- `resources/views/layouts/partials/footer.blade.php` - Footer

### 3. Pages
- `resources/views/dashboard.blade.php` - Halaman dashboard (default: `/`)
- `resources/views/blank-page.blade.php` - Template blank page (`/blank-page`)

### 4. Routes
Updated `routes/web.php` dengan:
- `/` - Dashboard
- `/blank-page` - Blank Page

### 5. Documentation
- `LAYOUT_DOCUMENTATION.md` - Dokumentasi lengkap

## Cara Testing

1. **Jalankan Laravel Server**
   ```bash
   php artisan serve
   ```

2. **Akses di Browser**
   - Dashboard: http://localhost:8000
   - Blank Page: http://localhost:8000/blank-page

## Struktur Blank Page

Setiap halaman minimal berisi:
1. ✅ **Title halaman** - `<h3 class="page-title">`
2. ✅ **Breadcrumb** - `<ol class="breadcrumb">`
3. ✅ **Card dengan border** - `<div class="card">`

## Template untuk Halaman Baru

```blade
@extends('layouts.app')

@section('title', 'Nama Halaman')

@section('content')
<div class="page-header">
    <h3 class="page-title">Nama Halaman</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active">Nama Halaman</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Card Title</h4>
                <p class="card-description">Description</p>
                <!-- Content here -->
            </div>
        </div>
    </div>
</div>
@endsection
```

## Features

✅ Responsive design (Desktop, Tablet, Mobile)
✅ Sidebar toggle (desktop & mobile)
✅ Material Design Icons
✅ Minimal CSS/JS (hanya yang diperlukan)
✅ Grid system untuk layout
✅ Card components dengan border
✅ Breadcrumb navigation
✅ Clean & modern design

## Lihat Dokumentasi Lengkap

Untuk informasi lebih detail, baca `LAYOUT_DOCUMENTATION.md`
