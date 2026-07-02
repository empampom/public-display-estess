<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AntrianPoliklinikController extends Controller
{
    public function tampilan($kode)
    {
        $list_video_edukasi = DB::table('video_edukasi')
            ->select('tipe', 'url')
            ->where('flag_aktif', 1)
            ->whereNull('deleted_at')
            ->orderBy('urutan')
            ->orderBy('judul')
            ->get();

        return view('antrian_poliklinik.tampilan', compact('kode', 'list_video_edukasi'));
    }

    public function tampilanCheck($kode)
    {
        $antrian_dokter = DB::table('antrian_dokter')->where('id', $kode)->whereNull('deleted_at')->first();
        $detail_dokter = str_replace('|', ',', $antrian_dokter->detail);
        // dd($detail_dokter);
        $tanggal_masuk = date('Y-m-d');
        $query = "SELECT
                        r.id,
                        r.no_dokter,
                        r.panggil_dokter,
                        r.estimasi_dokter,
                        b.id as bagian_id,
                        b.nama,
                        dpjp_rawat.rawat_pegawai_id
                    FROM
                        registrasi r
                    JOIN dpjp_rawat ON 
                        dpjp_rawat.registrasi_id = r.id
                    LEFT JOIN registrasi_detail rd on
                        r.id = rd.registrasi_id
                    LEFT JOIN bagian b on
                        b.id = rd.bagian_id
                    WHERE r.tanggal_masuk = '$tanggal_masuk'
                        AND r.jenis_rawat = 'RJ'
                        AND (b.referensi_id = 1 OR b.kode_poli = 'IRM')
                        AND r.deleted_at IS NULL 
                        AND rd.deleted_at IS NULL
                        AND r.estimasi_dokter IS NOT NULL
                        AND r.panggil_dokter IS NULL
                        AND dpjp_rawat.rawat_pegawai_id IN ($detail_dokter)
                    ORDER BY r.estimasi_dokter DESC
                        LIMIT 1";
        $panggil_dong = DB::connection('estes_care')->select(DB::raw($query));
        // $urutan_sebelumnya = Session('urutan');
        // $klinik_sebelumnya = Session('klinik');
        $no_dokter = $panggil_dong[0]->no_dokter ?? 0;
        $klinik = $panggil_dong[0]->bagian_id ?? 0;
        if (isset($panggil_dong[0]->id)) {
            $panggil = 1;
            $id = $panggil_dong[0]->id;
            $urutan = $panggil_dong[0]->no_dokter;
            $klinik = $panggil_dong[0]->bagian_id;
            $pegawai = $panggil_dong[0]->rawat_pegawai_id ?? 0;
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
            $pegawai = 0;
        }

        return response()->json([
            'panggil' => $panggil,
            'id' => $id,
            'urutan' => $urutan,
            'klinik' => $klinik,
            'pegawai' => $pegawai ?? 0,
        ]);
    }

    public function tampilanListPanggil($kode)
    {
        $antrian_dokter = DB::table('antrian_dokter')->where('id', $kode)->whereNull('deleted_at')->first();
        $detail_dokter = str_replace('|', ',', $antrian_dokter->detail);
        $query = "SELECT
                    r.id,
                    r.no_dokter,
                    r.estimasi_dokter,
                    b.id as bagian_id,
                    b.nama as nama_bagian,
                    p.nama as nama_pasien,
                    p2.nama as nama_pegawai
                from
                    registrasi r
                join registrasi_detail rd on
                    r.id = rd.registrasi_id
                join bagian b on
                    b.id = rd.bagian_id
                join pasien p on
                    p.id = r.pasien_id
                join dpjp_rawat dr  on
                    r.id = dr.registrasi_id
                join pegawai p2 on 
                    p2.id = dr.rawat_pegawai_id 
                where
                    r.tanggal_masuk = current_date()
                    and r.jenis_rawat = 'RJ'
                    and (b.referensi_id = 1 OR b.kode_poli = 'IRM')
                    and r.deleted_at is null
                    and rd.deleted_at is null
                    and r.estimasi_dokter is not null
                    AND dr.rawat_pegawai_id IN ($detail_dokter)
                    -- ar.panggil_dokter is not null
                order by
                    r.estimasi_dokter desc
                limit 2";
        $data_kirim = DB::connection('estes_care')->select(DB::raw($query));

        return view('antrian_poliklinik.list_panggil', compact('data_kirim'));
    }

    public function tampilanListPasien($kode)
    {
        $antrian_dokter = DB::table('antrian_dokter')->where('id', $kode)->whereNull('deleted_at')->first();
        $detail_dokter = str_replace('|', ',', $antrian_dokter->detail);
        $hari_ini = date('Y-m-d');
        $query = "SELECT
                        b.nama as nama_bagian,
                        p2.nama as nama_pegawai,
                        r.no_dokter,
                        r.estimasi_dokter,
                        r.id,
                        b.id as bagian_id,
                        p.nama as nama_pasien,
                        jd.waktu_mulai,
                        jd.waktu_selesai,
                        pn.nasabah_id
                    from
                        registrasi r
                    join registrasi_detail rd on
                        r.id = rd.registrasi_id
                    join bagian b on
                        b.id = rd.bagian_id
                    join pasien p on
                        p.id = r.pasien_id
                    join dpjp_rawat dr on
                        r.id = dr.registrasi_id
                        and dr.deleted_at is null
                    join pegawai p2 on
                        p2.id = dr.rawat_pegawai_id
                        and p.deleted_at is null
                    join registrasi_nasabah rn on 
                        rn.registrasi_id = r.id 
                        and rn.deleted_at is null
                    join pasien_nasabah pn on 
                        pn.id = rn.pasien_nasabah_id 
                    left join jadwal_dokter jd on
                        jd.pegawai_id = p2.id 
                        and jd.deleted_at is null 
                        and jd.bagian_id = b.id 
                        and no_hari = IF(DAYOFWEEK('$hari_ini') = 1, 7, DAYOFWEEK('$hari_ini') - 1) 
                    where
                        r.tanggal_masuk = current_date()
                        and r.jenis_rawat = 'RJ'
                        and (b.referensi_id = 1 OR b.kode_poli = 'IRM')
                        and r.deleted_at is null
                        and rd.deleted_at is null
                        and r.estimasi_dokter is not null
                        AND dr.rawat_pegawai_id IN ($detail_dokter)
                        -- ar.panggil_dokter is not null
                    order by
                        r.estimasi_dokter desc
                    LIMIT 5";
        $data_kirim = DB::connection('estes_care')->select(DB::raw($query));

        return view('antrian_poliklinik.list_pasien', compact('data_kirim'));
    }

    public function tampilanUpdate(Request $request)
    {
        DB::connection('estes_care')->table('registrasi')->where('id', $request->id)->update(['panggil_dokter' => 1]);
        return response()->json([
            'response' => 'berhasil',
        ]);
    }
}
