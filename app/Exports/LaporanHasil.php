<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;

class LaporanHasil implements FromQuery
{
    use Exportable;

    public function __construct($tgl_awal, $tgl_akhir)
    {
        $this->tgl_awal = $tgl_awal;
        $this->tgl_akhir = $tgl_akhir;
    }

    public function query()
    {
        $list_antrian = DB::table('antrian_urutan')
            ->select(DB::raw('urutan', 'jenis', 'nama_pasien', 'no_mr', 'check_in', 'check_out', 'TIMESTAMPDIFF(MINUTE, check_in, check_out) AS waktu_tunggu'))
            ->whereRaw('CAST(check_in AS DATE) BETWEEN ? AND ?', [$this->tgl_awal, $this->tgl_akhir])
            ->orderBy('check_in')
            ->orderBy('jenis')
            ->orderBy('urutan');

        return $list_antrian;
    }
}
