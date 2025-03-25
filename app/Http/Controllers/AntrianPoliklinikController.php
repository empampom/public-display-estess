<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AntrianPoliklinikController extends Controller
{
    public function tampilan()
    {
        return view('antrian_poliklinik/tampilan');
    }

    public function tampilanCheck()
    {
        $tanggal_masuk = date('Y-m-d');
        $query = "SELECT
                        r.id,
                        r.no_dokter,
                        r.estimasi_dokter,
                        b.id as bagian_id,
                        b.nama
                    FROM
                        registrasi r
                    JOIN registrasi_detail rd on
                        r.id = rd.registrasi_id
                    JOIN bagian b on
                        b.id = rd.bagian_id
                    WHERE r.tanggal_masuk = '$tanggal_masuk'
                        AND r.jenis_rawat = 'RJ'
                        AND r.deleted_at IS NULL 
                        AND rd.deleted_at IS NULL
                        AND r.estimasi_dokter IS NOT NULL
                        AND r.panggil_dokter IS NULL
                    ORDER BY r.estimasi_dokter DESC
                        LIMIT 1";
        $panggil_dong = DB::connection('estes_care')->select(DB::raw($query));
        $urutan_sebelumnya = Session('urutan');
        $klinik_sebelumnya = Session('klinik');
        $no_dokter = $panggil_dong[0]->no_dokter ?? 0;
        $klinik = $panggil_dong[0]->bagian_id ?? 0;
        if(Session('tanggal') !== date('Y-m-d')){
            session()->invalidate();
            session()->regenerateToken();
        }
        // dd($urutan_sebelumnya,$klinik_sebelumnya,$no_dokter,$klinik);
        if($urutan_sebelumnya != $no_dokter || $klinik_sebelumnya != $klinik){
            if (isset($panggil_dong[0]->id)) {
                $panggil = 1;
                $id = $panggil_dong[0]->id;
                $urutan = $panggil_dong[0]->no_dokter;
                $klinik = $panggil_dong[0]->bagian_id;
                session([
                    'urutan' => $urutan,
                    'bagian_id' => $klinik,
                    'tanggal' => date('Y-m-d'),
                ]);
                DB::connection('estes_care')->table('registrasi')->where('id',$panggil_dong[0]->id)->update(['panggil_dokter' => 1]);
            } else {
                $panggil = 0;
                $id = 0;
                $urutan = 0;
                $klinik = 0;
            }
        }else {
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
        // $query = "SELECT
        //                 registrasi_urut.registrasi_urut_id,
        //                 registrasi_urut.urutan_ttv,
        //                 registrasi_urut.tgl_panggil,
        //                 pegawai.nama_pegawai,
        //                 bagian.nama_bagian,
        //                 pasien.nama_pasien
        //             FROM
        //                 registrasi_urut
        //             JOIN registrasi_detail ON
        //                 registrasi_urut.registrasi_detail_id = registrasi_detail.registrasi_detail_id
        //             JOIN registrasi ON
        //                 registrasi_detail.registrasi_id = registrasi.registrasi_id
        //             LEFT JOIN pegawai ON
        //                 registrasi_urut.pegawai_id = pegawai.pegawai_id
        //             JOIN bagian ON
        //                 registrasi_urut.bagian_id = bagian.bagian_id
        //             JOIN pasien ON
        //                 registrasi.pasien_id = pasien.pasien_id
        //             WHERE
        //                 registrasi_urut.tgl_urut::date = now()::date
        //                 AND registrasi_urut.status_panggil = 2
        //                 -- AND bagian.referensi_bagian = 1
        //                 -- AND registrasi_urut.urutan_ttv IS NOT NULL
        //                 AND registrasi_urut.tgl_panggil IS NOT NULL
        //                 AND registrasi_urut.status_batal IS NULL
        //                 AND registrasi_detail.status_batal IS NULL
        //                 AND registrasi.status_batal IS NULL
        //             ORDER BY
        //                 registrasi_urut.tgl_panggil DESC
        //             LIMIT 2";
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
                    and r.deleted_at is null
                    and rd.deleted_at is null
                    and r.estimasi_dokter is not null
                    and r.panggil_dokter is not null
                order by
                    r.estimasi_dokter desc
                limit 2";
        $data_kirim = DB::connection('estes_care')->select(DB::raw($query));

        return view('antrian_poliklinik/list_panggil', compact('data_kirim'));
    }

    public function tampilanListPasien()
    {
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
                        and r.deleted_at is null
                        and rd.deleted_at is null
                        and r.estimasi_dokter is not null
                        and r.panggil_dokter is not null
                    order by
                        r.estimasi_dokter desc
                    LIMIT 5";
        $data_kirim = DB::connection('estes_care')->select(DB::raw($query));

        return view('antrian_poliklinik/list_pasien', compact('data_kirim'));
    }

    public function tampilanUpdate(Request $request)
    {
        // DB::connection('phis')
        //     ->table('registrasi_urut')
        //     ->where('registrasi_urut_id', $request->id)
        //     ->update([
        //         'status_panggil' => 2,
        //         'tgl_panggil' => now()
        //     ]);

        return response()->json([
            'response' => 'berhasil',
        ]);
    }
}
