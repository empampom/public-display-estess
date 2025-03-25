<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

ini_set("memory_limit", "-1");
set_time_limit(0);

class DataController extends Controller
{
    public function form()
    {
        return view('isi_data.form');
    }

    public function action(Request $request)
    {
        $data = $request->validate([
            'tgl_awal' => 'required',
            'tgl_akhir' => 'required'
        ]);

        $awal = Carbon::createFromFormat('Y-m-d', $data['tgl_awal'])->startOfDay()->format('Y-m-d H:i:s');
        $akhir = Carbon::createFromFormat('Y-m-d', $data['tgl_akhir'])->endOfDay()->format('Y-m-d H:i:s');

        $list_antrian = DB::table('antrian_pasien')
            ->select(
                'id',
                'registrasi_id',
                'jenis_obat'
            )
            ->whereBetween('created_at', [$awal, $akhir])
            ->whereNull('deleted_at')
            ->whereNull('jenis_obat')
            ->get();

        foreach ($list_antrian as $antrian) {
            $query =   "SELECT
                            registrasi.registrasi_id,
                            peresepan_obat_detail.obat_racikan
                        FROM
                            registrasi
                        JOIN registrasi_detail ON
                            registrasi.registrasi_id = registrasi_detail.registrasi_id
                        JOIN peresepan_obat ON
                            registrasi_detail.registrasi_detail_id = peresepan_obat.registrasi_detail_id
                        JOIN peresepan_obat_detail ON
                            peresepan_obat.peresepan_obat_id = peresepan_obat_detail.peresepan_obat_id
                        WHERE
                            registrasi.status_batal IS NULL
                            AND registrasi_detail.status_batal IS NULL
                            AND peresepan_obat.status_batal IS NULL
                            AND peresepan_obat_detail.status_batal IS NULL
                            AND peresepan_obat_detail.obat_racikan IS NOT NULL
                            AND registrasi.registrasi_id = $antrian->registrasi_id";
            $cek_jenis_obat = DB::connection('phis')->selectOne(DB::raw($query));

            if (empty($cek_jenis_obat)) {
                $jenis_obat = 'Obat Jadi';
            } else {
                $jenis_obat = 'Obat Racikan';
            }

            DB::table('antrian_pasien')
                ->where('id', $antrian->id)
                ->update(['jenis_obat' => $jenis_obat]);
        }

        return redirect()->route('data.form')->with('status', ['success', 'Berhasil']);
    }
}
