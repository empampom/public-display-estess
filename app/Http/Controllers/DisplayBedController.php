<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisplayBedController extends Controller
{
    public function tampilan()
    {
        return view('display_bed.tampilan');
    }

    public function tampilanRefresh()
    {
        $query   = "SELECT
                        count(id) AS jumlah,
                        bagian_id,
                        kelas_id,
                        nama_bagian,
                        nama_kelas,
                        status
                    FROM
                        (
                        SELECT
                            bed.id,
                            bed.bagian_id,
                            bed.kelas_id,
                            bagian.nama AS nama_bagian,
                            kelas.nama AS nama_kelas,
                            bed.no_kamar,
                            bed.nama AS nama_bed,
                            CASE
                                bed.status WHEN 'Kosong' THEN 'Kosong'
                                ELSE 'Terisi'
                            END AS status
                        FROM
                            bed
                        JOIN bagian ON
                            bed.bagian_id = bagian.id
                        JOIN kelas ON
                            bed.kelas_id = kelas.id
                        WHERE
                            bed.deleted_at IS NULL
                            AND bagian.deleted_at IS NULL
                            AND kelas.deleted_at IS NULL
                            AND bed.status IN ('Kosong', 'Terisi', 'Persiapan Pulang')
                            AND bed.bagian_id NOT IN (12, 49, 90, 91, 92, 93, 94, 95, 96, 97, 100, 101, 102, 103, 104, 105, 106, 107)
                            AND bed.kelas_id NOT IN (11)) subquery
                    GROUP BY
                        bagian_id,
                        kelas_id,
                        nama_bagian,
                        nama_kelas,
                        status
                    ORDER BY
                        nama_bagian,
                        nama_kelas,
                        status";
        $data_kirim1 = DB::connection('estes_care')->select(DB::raw($query));

        $query   = "SELECT 
                        COUNT(bed_waitlist.id) AS jumlah_pesanan,
                        bed.bagian_id,
                        bed.kelas_id
                    FROM 
                        bed_waitlist
                    JOIN 
                        bed ON bed_waitlist.bed_id = bed.id
                    WHERE 
                        bed_waitlist.deleted_at IS NULL
                        AND bed.deleted_at IS NULL
                        AND bed_waitlist.approved_at IS NULL
                        AND DATEDIFF(NOW(), bed_waitlist.created_at) <= 2
                    GROUP BY 
                        bed.bagian_id,
                        bed.kelas_id";
        $data_kirim2 = DB::connection('estes_care')->select(DB::raw($query));

        return view('display_bed.list_bed', compact('data_kirim1', 'data_kirim2'));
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
        $list_bagian = DB::connection('estes_care')->select(DB::raw($query));

        return view('display_bed.visualisasi', compact('list_bagian'));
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
        $data_kirim = DB::connection('estes_care')->select(DB::raw($query));

        return view('display_bed.get_room', compact('data_kirim', 'bagian_id'));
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
        $data_kirim = DB::connection('estes_care')->select(DB::raw($query));

        return view('display_bed.get_bed', compact('data_kirim', 'bagian_id', 'jumlah_bed', 'no_kamar'));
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
        $list_bagian = DB::connection('estes_care')->select(DB::raw($query));

        return view('display_bed.display', compact('list_bagian'));
    }
}
