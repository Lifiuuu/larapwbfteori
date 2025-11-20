<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- Jangan lupa import DB facade

class HewanController extends Controller
{
    /**
     * Menampilkan daftar semua hewan.
     */
    public function index()
    {
        // 1. QUERY DITARUH DI SINI (CONTROLLER)
        $hewan_list = DB::table('pet as p')
            ->join('pemilik as pm', 'p.idpemilik', '=', 'pm.idpemilik')
            ->join('user as u', 'pm.iduser', '=', 'u.iduser')
            ->join('ras_hewan as rh', 'p.idras_hewan', '=', 'rh.idras_hewan')
            ->join('jenis_hewan as jh', 'rh.idjenis_hewan', '=', 'jh.idjenis_hewan')
            ->select(
                'p.nama as nama_hewan',
                'u.nama as nama_pemilik',
                'rh.nama_ras',
                'jh.nama_jenis_hewan'
            )
            ->where('p.is_deleted', 0)
            ->orderBy('u.nama')
            ->get();

        // 2. DATA DIKIRIM KE VIEW
        return view('hewan.index', [
            'daftar_hewan' => $hewan_list
        ]);
    }
}
?>