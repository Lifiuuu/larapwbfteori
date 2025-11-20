<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Rekam Medis</title>
</head>
<body>
    <div class="card">
        <h1>Riwayat Rekam Medis</h1>

        @if(isset($riwayat_rekam_medis) && $riwayat_rekam_medis->count() > 0)
            <div class="meta">
                <div class="pill">Total kunjungan: {{ $riwayat_rekam_medis->count() }}</div>
                <div class="pill">Nama hewan: {{ $riwayat_rekam_medis->first()->nama_hewan ?? '-' }}</div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Periksa</th>
                        <th>Dokter</th>
                        <th>Diagnosa</th>
                        <th>Tindakan</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat_rekam_medis as $i => $r)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($r->tanggal_periksa)->format('d M Y H:i') }}</td>
                        <td>{{ $r->nama_dokter }}</td>
                        <td>{{ $r->diagnosa }}</td>
                        <td>{{ $r->tindakan }}</td>
                        <td>{{ $r->detail_tindakan }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                <svg width="96" height="96" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity:0.6;margin-bottom:12px"><path d="M3 7H21" stroke="#9aa3b2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M6 10V19" stroke="#9aa3b2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M18 10V19" stroke="#9aa3b2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 10V6a3 3 0 013-3h0a3 3 0 013 3v4" stroke="#9aa3b2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <div>Tidak ada riwayat rekam medis untuk hewan ini.</div>
            </div>
        @endif
    </div>
</body>
</html>
