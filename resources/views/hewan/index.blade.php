<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Hewan</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🐾 Daftar Hewan</h1>
            <p>Sistem Manajemen Data Hewan Peliharaan</p>
        </div>

        <div class="stats">
            <div class="stat-card">
                <h3>{{ count($daftar_hewan) }}</h3>
                <p>Total Hewan</p>
            </div>
            <div class="stat-card">
                <h3>{{ $daftar_hewan->unique('nama_pemilik')->count() }}</h3>
                <p>Total Pemilik</p>
            </div>
            <div class="stat-card">
                <h3>{{ $daftar_hewan->unique('nama_jenis_hewan')->count() }}</h3>
                <p>Jenis Hewan</p>
            </div>
        </div>

        <div class="card">
            <div class="table-container">
                @if($daftar_hewan->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Hewan</th>
                            <th>Nama Pemilik</th>
                            <th>Jenis Hewan</th>
                            <th>Ras</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($daftar_hewan as $index => $hewan)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $hewan->nama_hewan }}</strong></td>
                            <td>{{ $hewan->nama_pemilik }}</td>
                            <td>
                                <span class="badge badge-jenis">{{ $hewan->nama_jenis_hewan }}</span>
                            </td>
                            <td>
                                <span class="badge badge-ras">{{ $hewan->nama_ras }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="empty-state">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    <h3>Tidak ada data hewan</h3>
                    <p>Belum ada hewan yang terdaftar dalam sistem</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
