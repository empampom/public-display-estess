<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function laporanForm($antrian_id)
    {
        return view('laporan.laporan_form', compact('antrian_id'));
    }

    public function laporanHasil(Request $request)
    {
        $data = $request->validate([
            'antrian_id' => 'required',
            'tgl_awal' => 'required',
            'tgl_akhir' => 'required'
        ]);

        $antrian_id = $data['antrian_id'];
        $awal = Carbon::createFromFormat('Y-m-d', $data['tgl_awal'])->startOfDay()->format('Y-m-d H:i:s');
        $akhir = Carbon::createFromFormat('Y-m-d', $data['tgl_akhir'])->endOfDay()->format('Y-m-d H:i:s');

        $list_antrian_urutan = DB::table('antrian_urutan')
            ->join('antrian_detail', 'antrian_urutan.antrian_detail_id', '=', 'antrian_detail.id')
            ->leftJoin('antrian_pasien', 'antrian_urutan.id', '=', 'antrian_pasien.antrian_urutan_id')
            ->select(
                'antrian_detail.nama AS jenis_antrian',
                'antrian_urutan.urutan',
                'antrian_urutan.check_in',
                'antrian_urutan.check_out',
                'antrian_pasien.nama_pasien',
                'antrian_pasien.nama_pegawai',
                'antrian_pasien.nama_bagian',
                'antrian_pasien.jenis_obat'
            )
            ->addSelect(DB::raw("TIMEDIFF(check_out, check_in) AS selisih"))
            ->where('antrian_detail.antrian_id', $antrian_id)
            ->whereBetween('antrian_urutan.created_at', [$awal, $akhir])
            ->whereNull('antrian_urutan.deleted_at')
            ->get();

        return view('laporan.laporan_hasil', compact('list_antrian_urutan'));
    }
}
