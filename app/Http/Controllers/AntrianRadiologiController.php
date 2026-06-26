<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AntrianRadiologiController extends Controller
{
    public function tampilan()
    {
        $list_video_edukasi = DB::table('video_edukasi')
            ->select('tipe', 'url')
            ->where('flag_aktif', 1)
            ->whereNull('deleted_at')
            ->orderBy('urutan')
            ->orderBy('judul')
            ->get();

        return view('antrian_radiologi.tampilan', compact('list_video_edukasi'));
    }

    public function tampilanCheck()
    {
        $query = "SELECT 
                    pemesanan_radiologi.id,
                    pemesanan_radiologi.status_pemanggilan,
                    pemesanan_radiologi.waktu_pemanggilan,
                    pemesanan_radiologi_detail.nama_tindakan,
                    bagian.nama as nama_bagian,
                    bagian.id as bagian_id
                from
                    pemesanan_radiologi
                join pemesanan_radiologi_detail on
                    pemesanan_radiologi.id = pemesanan_radiologi_detail.pemesanan_radiologi_id
                join registrasi_detail on 
                    registrasi_detail.id = pemesanan_radiologi.registrasi_detail_id
                join bagian on
                    bagian.id = registrasi_detail.bagian_id
                where
                    pemesanan_radiologi.deleted_at is NULL
                    and pemesanan_radiologi.status_pemanggilan in (1, 2)
                ORDER BY
                    pemesanan_radiologi.waktu_pemanggilan ASC
                limit 1";
        $panggil_dong = DB::connection('estes_care')->select(DB::raw($query));
        // $urutan_sebelumnya = Session('urutan');
        // $klinik_sebelumnya = Session('klinik');
        $no_dokter = $panggil_dong[0]->no_dokter ?? 0;
        $klinik = $panggil_dong[0]->bagian_id ?? 0;
        if (isset($panggil_dong[0]->id)) {
            $panggil = 1;
            $id = $panggil_dong[0]->id;
            $urutan = $panggil_dong[0]->status_pemanggilan;
            $klinik = $panggil_dong[0]->bagian_id;
            // session([
            //     'urutan' => $urutan,
            //     'bagian_id' => $klinik,
            //     'tanggal' => date('Y-m-d'),
            // ]);
            // DB::connection('estes_care')->table('registrasi')->where('id',$panggil_dong[0]->id)->update(['panggil_dokter' => 1]);
        } else {
            $panggil = 0;
            $id = 0;
            $urutan = 0;
            $klinik = 0;
        }

        return response()->json([
            'panggil' => $panggil,
            'id' => $id,
            'urutan' => $urutan,
            'klinik' => $klinik,
        ]);
    }

    public function tampilanListPanggil()
    {
        $query = "SELECT 
                    pemesanan_radiologi.id,
                    pemesanan_radiologi.status_pemanggilan,
                    pemesanan_radiologi.waktu_pemanggilan,
                    pemesanan_radiologi_detail.nama_tindakan,
                    bagian.nama as nama_bagian,
                    bagian.id as bagian_id,
                    pasien.nama as nama_pasien
                from
                    pemesanan_radiologi
                join pemesanan_radiologi_detail on
                    pemesanan_radiologi.id = pemesanan_radiologi_detail.pemesanan_radiologi_id
                join registrasi_detail on 
                    registrasi_detail.id = pemesanan_radiologi.registrasi_detail_id
                join bagian on
                    bagian.id = registrasi_detail.bagian_id
                join pasien on
                    pemesanan_radiologi.pasien_id = pasien.id
                where
                    pemesanan_radiologi.deleted_at is NULL
                    and pemesanan_radiologi.status_pemanggilan = 3
                ORDER BY
                    pemesanan_radiologi.waktu_pemanggilan DESC
                limit 2";
        $data_kirim = DB::connection('estes_care')->select(DB::raw($query));

        return view('antrian_radiologi.list_panggil', compact('data_kirim'));
    }

    public function tampilanListPasien()
    {
        $antrian_dokter = DB::table('antrian_dokter')->whereNull('deleted_at')->first();
        $detail_dokter = str_replace('|', ',', $antrian_dokter->detail);
        $hari_ini = date('Y-m-d');
        $query = "SELECT 
                    pemesanan_radiologi.id,
                    pemesanan_radiologi.status_pemanggilan,
                    pemesanan_radiologi.waktu_pemanggilan,
                    pemesanan_radiologi_detail.nama_tindakan,
                    bagian.nama as nama_bagian,
                    bagian.id as bagian_id,
                    pasien.nama as nama_pasien,
                    asal_order.nama as nama_asal_order
                from
                    pemesanan_radiologi
                join pemesanan_radiologi_detail on
                    pemesanan_radiologi.id = pemesanan_radiologi_detail.pemesanan_radiologi_id
                join registrasi_detail on 
                    registrasi_detail.id = pemesanan_radiologi.registrasi_detail_id
                join bagian on
                    bagian.id = registrasi_detail.bagian_id
                    and bagian.referensi_id = 1
                join bagian asal_order on
                    asal_order.id = pemesanan_radiologi.bagian_id
                join pasien on
                    pemesanan_radiologi.pasien_id = pasien.id
                where
                    pemesanan_radiologi.deleted_at is NULL
                ORDER BY
                    pemesanan_radiologi.created_at desc
                limit 5";
        $data_kirim = DB::connection('estes_care')->select(DB::raw($query));

        return view('antrian_radiologi.list_pasien', compact('data_kirim'));
    }

    public function tampilanUpdate(Request $request)
    {
        DB::connection('estes_care')->table('pemesanan_radiologi')->where('id', $request->id)->update(['status_pemanggilan' => 3]);
        return response()->json([
            'response' => 'berhasil',
        ]);
    }
}
