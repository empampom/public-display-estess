<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AntrianFarmasiController extends Controller
{
    private const ANTRIAN_IDS = [1, 5];

    public function tampilan()
    {
        $tanggal = Carbon::now()->isoFormat('dddd, D MMMM Y');

        $latestCalls = [
            'jadi' => $this->latestCalled('Obat Jadi'),
            'racikan' => $this->latestCalled('Obat Racikan'),
        ];

        $list_video_edukasi = DB::table('video_edukasi')
            ->select('tipe', 'url')
            ->where('flag_aktif', 1)
            ->whereNull('deleted_at')
            ->orderBy('urutan')
            ->orderBy('judul')
            ->get();

        return view('antrian_urutan.tampilan_farmasi', compact('tanggal', 'latestCalls', 'list_video_edukasi'));
    }

    public function tampilanCheck()
    {
        $call = DB::table('antrian_urutan')
            ->join('antrian_pasien', 'antrian_urutan.id', '=', 'antrian_pasien.antrian_urutan_id')
            ->join('antrian_detail', 'antrian_urutan.antrian_detail_id', '=', 'antrian_detail.id')
            ->join('antrian_loket', 'antrian_urutan.antrian_loket_id', '=', 'antrian_loket.id')
            ->select(
                'antrian_urutan.id',
                'antrian_urutan.urutan',
                'antrian_detail.kode',
                'antrian_loket.nama AS loket',
                'antrian_pasien.nama_pasien',
                'antrian_pasien.nama_pegawai',
                'antrian_pasien.nama_bagian',
                'antrian_pasien.jenis_obat'
            )
            ->whereDate('antrian_urutan.check_in', date('Y-m-d'))
            ->where('antrian_urutan.panggil', 1)
            ->whereIn('antrian_detail.antrian_id', self::ANTRIAN_IDS)
            ->whereIn('antrian_pasien.jenis_obat', ['Obat Jadi', 'Obat Racikan', 'Racikan'])
            ->orderBy('antrian_urutan.urutan')
            ->orderBy('antrian_detail.kode')
            ->first();

        if ($call && $call->jenis_obat === 'Racikan') {
            $call->jenis_obat = 'Obat Racikan';
        }

        return response()->json(['call' => $call]);
    }

    public function tampilanUpdate(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer',
        ]);

        DB::table('antrian_urutan')
            ->where('id', $data['id'])
            ->where('panggil', 1)
            ->whereIn('antrian_detail_id', function ($query) {
                $query->select('id')
                    ->from('antrian_detail')
                    ->whereIn('antrian_id', self::ANTRIAN_IDS);
            })
            ->update(['panggil' => 2]);

        return response()->noContent();
    }

    private function latestCalled($jenis_obat)
    {
        $jenis_obat_values = $jenis_obat === 'Obat Racikan'
            ? ['Obat Racikan', 'Racikan']
            : [$jenis_obat];

        return DB::table('antrian_urutan')
            ->join('antrian_pasien', 'antrian_urutan.id', '=', 'antrian_pasien.antrian_urutan_id')
            ->join('antrian_detail', 'antrian_urutan.antrian_detail_id', '=', 'antrian_detail.id')
            ->select(
                'antrian_urutan.urutan',
                'antrian_detail.kode',
                'antrian_pasien.nama_pasien',
                'antrian_pasien.nama_pegawai',
                'antrian_pasien.nama_bagian'
            )
            ->whereDate('antrian_urutan.check_in', date('Y-m-d'))
            ->where('antrian_urutan.panggil', 2)
            ->whereIn('antrian_detail.antrian_id', self::ANTRIAN_IDS)
            ->whereIn('antrian_pasien.jenis_obat', $jenis_obat_values)
            ->orderByDesc('antrian_urutan.urutan')
            ->orderByDesc('antrian_detail.kode')
            ->first();
    }
}
