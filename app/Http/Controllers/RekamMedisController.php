<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekamMedisController extends Controller
{
    //
    public function riwayatRekamMedis()
    {
   
        $id_pet_to_check = 8; // ID hewan yang ingin dicek riwayatnya

        $history = DB::table('rekam_medis as rm')
            ->join('temu_dokter as td', 'rm.idreservasi_dokter', '=', 'td.idreservasi_dokter')
            ->join('pet as p', 'td.idpet', '=', 'p.idpet')
            ->join('detail_rekam_medis as drm', 'rm.idrekam_medis', '=', 'drm.idrekam_medis')
            ->join('kode_tindakan_terapi as ktt', 'drm.idkode_tindakan_terapi', '=', 'ktt.idkode_tindakan_terapi')
            ->join('role_user as ru_dokter', 'rm.dokter_pemeriksa', '=', 'ru_dokter.idrole_user')
            ->join('user as u_dokter', 'ru_dokter.iduser', '=', 'u_dokter.iduser')
            ->select(
                'p.nama as nama_hewan',
                'rm.created_at as tanggal_periksa',
                'rm.diagnosa',
                'ktt.deskripsi_tindakan_terapi as tindakan',
                'drm.detail as detail_tindakan',
                'u_dokter.nama as nama_dokter'
            )
            ->where('p.idpet', $id_pet_to_check)
            ->orderBy('rm.created_at', 'desc')
            ->get();

        return view('rekam_medis.riwayat', [
            'riwayat_rekam_medis' => $history
        ]);
    }
}

?>