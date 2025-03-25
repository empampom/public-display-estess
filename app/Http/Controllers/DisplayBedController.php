<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisplayBedController extends Controller
{
    public function tampilan()
    {
        return view('display_bed/tampilan');
    }

    public function tampilanRefresh()
    {
        $query   = "SELECT
                        count(bed_id) AS jumlah,
                        bagian_id,
                        nama_bagian,
                        kelas_ruang_id,
                        nama_kelas_ruang,
                        status
                    FROM
                        (
                        SELECT
                            bed.bed_id,
                            bagian.bagian_id,
                            bagian.nama_bagian,
                            kelas_ruang.kelas_ruang_id,
                            kelas_ruang.nama_kelas_ruang,
                            bed.no_kamar,
                            bed.nama_bed,
                            CASE
                                bed.status_bed WHEN 1 THEN 1
                                ELSE 2
                            END AS status
                        FROM
                            bed
                        JOIN bagian ON
                            bed.bagian_id = bagian.bagian_id
                        JOIN kelas_ruang ON
                            bed.kelas_id = kelas_ruang.kelas_ruang_id
                        WHERE
                            bed.status_batal IS NULL
                            AND bagian.status_batal IS NULL
                            AND kelas_ruang.status_batal IS NULL
                            AND bed.status_bed IN (1, 4, 5)
                            AND bed.bagian_id NOT IN (12, 49, 64, 75, 90, 91, 92, 93, 94, 95, 96, 97, 100, 101, 102, 103, 104, 105, 106, 107)
                            AND bed.kelas_id NOT IN (11)) subquery
                    GROUP BY
                        bagian_id,
                        nama_bagian,
                        kelas_ruang_id,
                        nama_kelas_ruang,
                        status
                    ORDER BY
                        nama_bagian,
                        kelas_ruang_id,
                        status";
        $data_kirim1 = DB::connection('phis')->select(DB::raw($query));

        $query   = "SELECT
                        count(bed_waitlist.bed_waitlist_id) AS jumlah_pesanan,
                        bed.bagian_id,
                        bed.kelas_id
                    FROM
                        bed_waitlist
                    JOIN bed ON
                        bed_waitlist.bed_id_tujuan = bed.bed_id
                    WHERE
                        bed_waitlist.status_batal IS NULL
                        AND bed.status_batal IS NULL
                        AND bed_waitlist.tgl_approve IS NULL
                        AND bed_waitlist.bed_id_asal = 0
                        AND status_bed_waitlist = 1
                        AND DATE_PART('day', now() - bed_waitlist.input_time) <= 2
                    GROUP BY
                        bagian_id,
                        kelas_id";
        $data_kirim2 = DB::connection('phis')->select(DB::raw($query));

        return view('display_bed/list_bed', compact('data_kirim1', 'data_kirim2'));
    }

    public function visualisasi()
    {
        $query   = "SELECT
                        bagian_id,
                        nama_bagian
                    FROM
                        bagian
                    WHERE
                        referensi_bagian = 2
                        AND status_batal IS NULL
                        AND bagian_id NOT IN (88)
                    ORDER BY
                        nama_bagian";
        $list_bagian = DB::connection('phis')->select(DB::raw($query));

        return view('display_bed/visualisasi', compact('list_bagian'));
    }

    public function visualisasiGetRoom(Request $request)
    {
        $bagian_id = $request->bagian_id;

        $query   = "SELECT
                        bagian.bagian_id,
                        bagian.nama_bagian,
                        bed.no_kamar,
                        count(bed.bed_id) AS jumlah_bed
                    FROM
                        bed
                    JOIN bagian ON
                        bed.bagian_id = bagian.bagian_id
                    WHERE
                        bed.status_batal IS NULL
                        AND bagian.status_batal IS NULL
                        AND bagian.bagian_id = $bagian_id
                    GROUP BY
                        bagian.bagian_id,
                        bagian.nama_bagian,
                        bed.no_kamar
                    ORDER BY
                        bagian.bagian_id,
                        bed.no_kamar";
        $data_kirim = DB::connection('phis')->select(DB::raw($query));

        return view('display_bed/get_room', compact('data_kirim', 'bagian_id'));
    }

    public function visualisasiGetBed($bagian_id, $jumlah_bed, $no_kamar)
    {
        $query   = "SELECT
                        bed.bed_id,
                        bed.bagian_id,
                        bed.no_kamar,
                        bed.nama_bed,
                        bed.status_bed,
                        kelas_ruang.nama_kelas_ruang,
                        pasien.no_mr,
                        pasien.nama_pasien,
                        CASE
                            pasien.jenis_kelamin WHEN 'Perempuan' THEN 'venus'
                            WHEN 'Laki-Laki' THEN 'mars'
                        END AS bentuk_kelamin,
                        CASE
                            pasien.jenis_kelamin WHEN 'Perempuan' THEN 'pink'
                            WHEN 'Laki-Laki' THEN 'blue'
                        END AS warna_kelamin,
                        subquery2.time_pulang
                    FROM
                        bed
                    JOIN kelas_ruang ON
                        bed.kelas_id = kelas_ruang.kelas_ruang_id
                    JOIN (
                        SELECT
                            bed_log.bed_id,
                            bed_log.time_pulang
                        FROM
                            bed_log
                        JOIN (
                            SELECT
                                bed_log.bed_id,
                                max(bed_log.bed_log_id) AS bed_log_id_max
                            FROM
                                bed_log
                            JOIN bed ON
                                bed_log.bed_id = bed.bed_id
                            WHERE
                                bed.status_batal IS NULL
                            GROUP BY
                                bed_log.bed_id
                            ORDER BY
                                bed_log.bed_id) subquery1 ON
                            bed_log.bed_log_id = subquery1.bed_log_id_max) subquery2
                        ON
                        bed.bed_id = subquery2.bed_id
                    LEFT JOIN pasien ON
                        bed.pasien_id_1 = pasien.pasien_id
                    WHERE
                        bed.status_batal IS NULL
                        AND bagian_id = $bagian_id
                        AND no_kamar = '$no_kamar'
                    ORDER BY
                        no_kamar,
                        nama_bed";
        $data_kirim = DB::connection('phis')->select(DB::raw($query));

        return view('display_bed/get_bed', compact('data_kirim', 'bagian_id', 'jumlah_bed', 'no_kamar'));
    }

    public function visualisasiDisplay()
    {
        $query   = "SELECT
                        bagian.bagian_id,
                        bagian.nama_bagian,
                        count(bed.bed_id) AS jumlah_bed
                    FROM
                        bed
                    JOIN bagian ON
                        bed.bagian_id = bagian.bagian_id
                    WHERE
                        bed.status_batal IS NULL
                        AND bagian.status_batal IS NULL
                        AND bed.bagian_id NOT IN (12, 49, 64, 75, 90, 91, 92, 93, 94, 95, 96, 97, 100, 101, 102, 103, 104, 105, 106, 107)
                    GROUP BY
                        bagian.bagian_id,
                        bagian.nama_bagian
                    ORDER BY
                        bagian.bagian_id";
        $list_bagian = DB::connection('phis')->select(DB::raw($query));

        return view('display_bed/display', compact('list_bagian'));
    }
}
