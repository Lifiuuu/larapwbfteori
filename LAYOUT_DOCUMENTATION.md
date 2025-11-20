# Purple Admin Layout - Laravel Implementation

## Overview
Layout dasar untuk aplikasi Laravel menggunakan template Purple Admin. Layout ini telah disesuaikan dengan minimal assets yang diperlukan untuk blank page.

## Struktur File

### Assets (public/assets/)
```
public/assets/
├── css/
│   └── purple-admin.css     # CSS minimal untuk blank page
└── js/
    └── purple-admin.js      # JavaScript untuk toggle sidebar
```

### Views (resources/views/)
```
resources/views/
├── layouts/
│   ├── app.blade.php        # Master layout
│   └── partials/
│       ├── navbar.blade.php  # Top navigation bar
│       ├── sidebar.blade.php # Side navigation menu
│       └── footer.blade.php  # Footer section
└── blank-page.blade.php     # Contoh halaman blank
```

## Fitur Utama

### 1. Master Layout (app.blade.php)
- Struktur dasar HTML5
- Material Design Icons (CDN)
- CSS dan JS custom minimal
- Section untuk content, styles, dan scripts

### 2. Navbar (navbar.blade.php)
- Fixed top navigation
- Sidebar toggle button
- Right side icons (notifications, profile, logout)
- Responsive design

### 3. Sidebar (sidebar.blade.php)
- Fixed left sidebar
- Menu items dengan icons
- Active state untuk current page
- Collapsible pada mobile

### 4. Blank Page Template
Setiap blank page berisi:
- **Title halaman** - H3 dengan class `page-title`
- **Breadcrumb** - Navigasi hirarkis
- **Card** - Container dengan border untuk konten utama

## Cara Menggunakan

### Membuat Halaman Baru

1. **Buat file blade baru** di `resources/views/`:
```blade
@extends('layouts.app')

@section('title', 'Judul Halaman')

@section('content')
<div class="page-header">
    <h3 class="page-title">Judul Halaman</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active">Judul Halaman</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Card Title</h4>
                <p class="card-description">Description here</p>
                <!-- Your content here -->
            </div>
        </div>
    </div>
</div>
@endsection
```

2. **Tambahkan route** di `routes/web.php`:
```php
Route::get('/nama-halaman', function () {
    return view('nama-halaman');
});
```

3. **Update sidebar** di `resources/views/layouts/partials/sidebar.blade.php`:
```blade
<li class="nav-item {{ request()->is('nama-halaman') ? 'active' : '' }}">
    <a class="nav-link" href="{{ url('/nama-halaman') }}">
        <i class="mdi mdi-icon-name menu-icon"></i>
        <span class="menu-title">Nama Menu</span>
    </a>
</li>
```

## Grid System

Layout menggunakan grid system sederhana:
- `.col-12` - Full width (100%)
- `.col-md-6` - Half width pada medium screens (≥768px)
- `.col-lg-4` - Third width pada large screens (≥992px)

Contoh penggunaan:
```blade
<div class="row">
    <div class="col-md-6">
        <div class="card">...</div>
    </div>
    <div class="col-md-6">
        <div class="card">...</div>
    </div>
</div>
```

## Komponen Utama

### Card Component
```blade
<div class="card">
    <div class="card-body">
        <h4 class="card-title">Title</h4>
        <p class="card-description">Description</p>
        <!-- Content -->
    </div>
</div>
```

### Breadcrumb
```blade
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item"><a href="/parent">Parent</a></li>
        <li class="breadcrumb-item active">Current</li>
    </ol>
</nav>
```

### Page Header
```blade
<div class="page-header">
    <h3 class="page-title">Page Title</h3>
    <nav aria-label="breadcrumb">
        <!-- Breadcrumb here -->
    </nav>
</div>
```

## Icon Usage

Template menggunakan Material Design Icons. Contoh icon yang tersedia:
- `mdi-home` - Home icon
- `mdi-file-outline` - File/Document icon
- `mdi-paw` - Animal/Pet icon
- `mdi-medical-bag` - Medical icon
- `mdi-cog` - Settings icon
- `mdi-account-circle` - User profile icon
- `mdi-bell-outline` - Notification icon

Cara menggunakan:
```blade
<i class="mdi mdi-home"></i>
```

Lihat semua icon di: https://materialdesignicons.com/

## Responsive Design

Layout otomatis responsive:
- **Desktop (≥992px)**: Sidebar ditampilkan, full layout
- **Tablet (768px-991px)**: Sidebar tersembunyi, dapat di-toggle
- **Mobile (<768px)**: Sidebar off-canvas, menu hamburger

### Sidebar Toggle Modes
- **Desktop**: Toggle ke icon-only mode (class `sidebar-icon-only` pada body)
- **Mobile**: Toggle ke off-canvas sidebar (class `active` pada sidebar)

## Utility Classes

### Margin
- `mb-0, mb-1, mb-2, mb-3, mb-4` - Margin bottom
- `mt-0, mt-1, mt-2, mt-3, mt-4` - Margin top

### Flexbox
- `d-flex` - Display flex
- `justify-content-between` - Space between items
- `align-items-center` - Center items vertically

### Text
- `text-muted` - Muted/secondary text color

## CSS Variables

Warna dapat diubah dengan memodifikasi CSS variables di `purple-admin.css`:
```css
:root {
  --primary: #6C63FF;
  --secondary: #6c757d;
  --success: #0ddbb9;
  --info: #0aa5ff;
  --warning: #ffc107;
  --danger: #ff4d6b;
  --sidebar-bg: #1a1a27;
  --navbar-bg: #ffffff;
  --body-bg: #f4f5f7;
  --card-bg: #ffffff;
}
```

## Testing

Untuk mengetes layout:
1. Jalankan Laravel development server: `php artisan serve`
2. Akses halaman blank page: `http://localhost:8000/blank-page`
3. Test responsive dengan resize browser window
4. Test sidebar toggle pada desktop dan mobile

## Catatan Penting

1. **Minimal Assets**: CSS dan JS hanya berisi yang diperlukan untuk blank page
2. **No Dependencies**: Tidak memerlukan library JavaScript tambahan (vanilla JS)
3. **CDN Icons**: Material Design Icons di-load dari CDN
4. **Customizable**: Mudah disesuaikan dengan kebutuhan proyek
5. **Laravel Compatible**: Sepenuhnya kompatibel dengan Blade templating

## Troubleshooting

### Sidebar tidak toggle
- Pastikan `purple-admin.js` ter-load dengan benar
- Check console browser untuk error JavaScript

### Style tidak muncul
- Pastikan path asset correct: `{{ asset('assets/css/purple-admin.css') }}`
- Clear browser cache

### Icon tidak muncul
- Check koneksi internet (CDN Material Design Icons)
- Verify CDN link di `app.blade.php`

## Next Steps

Untuk menambahkan fitur lebih lanjut:
1. Tambahkan form components untuk input data
2. Tambahkan table components untuk list data
3. Tambahkan modal/popup components
4. Tambahkan chart/graph components
5. Integrasikan dengan controller dan database

---
**Created**: November 2025
**Template**: Purple Admin
**Framework**: Laravel 11
