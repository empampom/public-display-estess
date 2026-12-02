<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// use App\Exports\LaporanHasil;
// use Maatwebsite\Excel\Facades\Excel;

class AntrianUrutanController extends Controller
{
    public function penomoran($antrian_id)
    {
        $tanggal = Carbon::now()->isoFormat('dddd, D MMMM Y');

        $antrian = DB::table('antrian')
            ->where('id', $antrian_id)
            ->first();

        $list_antrian_detail = DB::table('antrian_detail')
            ->select('id', 'nama', 'kode')
            ->where('antrian_id', $antrian_id)
            ->whereNull('deleted_at')
            ->orderBy('kode')
            ->get();

        $list_antrian_urutan = DB::table('antrian_urutan')
            ->join('antrian_detail', 'antrian_urutan.antrian_detail_id', '=', 'antrian_detail.id')
            ->selectRaw('antrian_detail_id, max(urutan) as max_urutan')
            ->where('antrian_id', $antrian_id)
            ->whereDate('check_in', date('Y-m-d'))
            ->whereNull('antrian_detail.deleted_at')
            ->groupBy('antrian_detail_id')
            ->orderBy('kode')
            ->get();

        return view('antrian_urutan/penomoran', compact('tanggal', 'antrian', 'list_antrian_detail', 'list_antrian_urutan', 'antrian_id'));
    }

    public function penomoranAdd($antrian_id, $antrian_detail_id)
    {
        $urutan_max = DB::table('antrian_urutan')
            ->where('antrian_detail_id', $antrian_detail_id)
            ->whereDate('check_in', date('Y-m-d'))
            ->max('urutan');

        $max_id = DB::table('antrian_urutan')->insertGetId([
            'created_at' => now(),
            'check_in' => now(),
            'antrian_detail_id' => $antrian_detail_id,
            'urutan' => $urutan_max + 1,
        ]);

        $print = DB::table('antrian_urutan')
            ->join('antrian_detail', 'antrian_urutan.antrian_detail_id', '=', 'antrian_detail.id')
            ->join('antrian', 'antrian_detail.antrian_id', '=', 'antrian.id')
            ->select('antrian.nama AS nama_antrian', 'antrian_detail.nama AS nama_antrian_detail', 'antrian_detail.kode', 'antrian_urutan.urutan')
            ->where('antrian_urutan.id', $max_id)
            ->first();

        return redirect()->route('antrian_urutan.penomoran', ['antrian_id' => $antrian_id])->with('status', ['success', 'Cetak bukti antrian', $print]);
    }

    // public function perjanjianPrint($nama_pasien,$no_mr,$nama_bagian,$jenis_periksa_lab,$tgl_order,$tgl_kontrol)
    public function perjanjianPrint()
    {
        // dd($_GET);
        // date('l, d-M-Y', strtotime($_GET['tanggalnya']))
        $hari = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $num = date('N', strtotime($_GET['tanggalnya']));
        $harinya = $hari[$num];
        $tanggal = date('Y-m-d', strtotime($_GET['tanggalnya']));
        $pecahkan = explode('-', $tanggal);
        $tanggalnya = $harinya . ', ' . $pecahkan[2] . ' ' . $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
        $data = [
            'nama_pasien' => $_GET['nama_pasien'],
            'no_mr' => $_GET['no_mr'],
            'nama_bagian' => $_GET['nama_bagian'],
            'jenis_periksa_lab' => $_GET['jenis_periksa_lab'],
            'tgl_order' => $_GET['tgl_order'],
            'tgl_kontrol' => $_GET['tgl_kontrol'],
            'tanggalnya' => $tanggalnya,
        ];
        $cek = DB::table('perjanjian')->where('registrasi_id', $_GET['registrasi_id'])->first();
        if (empty($cek)) {
            // dd('ok');
            DB::table('perjanjian')
                ->insert([
                    'created_at' => now(),
                    'no_mr' => $_GET['no_mr'],
                    'registrasi_id' => $_GET['registrasi_id'],
                    'nama_bagian' => $_GET['nama_bagian'],
                    'tanggal_perjanjian' => $_GET['tanggalnya'],
                ]);
        } else {
            DB::table('perjanjian')
                ->where('registrasi_id', $_GET['registrasi_id'])
                ->update([
                    'updated_at' => now(),
                    'tanggal_perjanjian' => $_GET['tanggalnya'],
                ]);
        }

        // dd($data);
        return redirect()->route('antrian_urutan.perjanjian', ['antrian_id' => 3])->with('status', ['success', 'Cetak bukti antrian', $data]);
    }

    public function perjanjianPrintRadiologi()
    {
        // date('l, d-M-Y', strtotime($_GET['tanggalnya']))
        $hari = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $num = date('N', strtotime($_GET['tanggalnya']));
        $harinya = $hari[$num];
        $tanggal = date('Y-m-d', strtotime($_GET['tanggalnya']));
        $pecahkan = explode('-', $tanggal);
        $tanggalnya = $harinya . ', ' . $pecahkan[2] . ' ' . $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
        $data = [
            'nama_pasien' => $_GET['nama_pasien'],
            'no_mr' => $_GET['no_mr'],
            'nama_bagian' => $_GET['nama_bagian'],
            'jenis_periksa_rad' => $_GET['jenis_periksa_rad'],
            'tgl_order' => $_GET['tgl_order'],
            'tgl_kontrol' => $_GET['tgl_kontrol'],
            'tanggalnya' => $tanggalnya,
        ];

        // dd($data);
        return redirect()->route('antrian_urutan.perjanjian_radiologi', ['antrian_id' => 3])->with('status', ['success', 'Cetak bukti antrian', $data]);
    }

    public function penomoranAddDetail(Request $request)
    {
        $urutan_max = DB::table('antrian_urutan')
            ->where('antrian_detail_id', $request->antrian_detail_id)
            ->whereDate('check_in', date('Y-m-d'))
            ->max('urutan');

        DB::beginTransaction();
        try {
            $max_id = DB::table('antrian_urutan')->insertGetId([
                'created_at' => now(),
                'check_in' => now(),
                'antrian_detail_id' => $request->antrian_detail_id,
                'urutan' => $urutan_max + 1,
            ]);

            $no_mr = Str::substr($request->pasien, 0, 8);
            $today = date('Y-m-d');
            // $query = "SELECT
            //                 registrasi.registrasi_id,
            //                 pasien.no_mr,
            //                 pasien.nama_pasien,
            //                 users.nama_pegawai,
            //                 bagian.nama_bagian
            //             FROM
            //                 pasien
            //             JOIN registrasi ON
            //                 pasien.pasien_id = registrasi.pasien_id
            //             JOIN registrasi_detail ON
            //                 registrasi.registrasi_id = registrasi_detail.registrasi_id
            //             JOIN penanggung_rawat ON
            //                 registrasi.registrasi_id = penanggung_rawat.registrasi_id
            //             JOIN users ON
            //                 penanggung_rawat.rawat_user_id = users.user_id
            //             JOIN bagian ON
            //                 registrasi_detail.bagian_id = bagian.bagian_id
            //             WHERE
            //                 registrasi.status_batal IS NULL
            //                 AND registrasi_detail.status_batal IS NULL
            //                 AND bagian.referensi_bagian = 1
            //                 AND registrasi.tgl_masuk::date = '$today'
            //                 AND pasien.no_mr = '$no_mr'";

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
                        and b.deleted_at is null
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
                        r.estimasi_dokter desc";
            $registrasi = DB::connection('estes_care')->selectOne(DB::raw($query));

            $query = "SELECT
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
                            AND registrasi.registrasi_id = $registrasi->registrasi_id";
            $cek_jenis_obat = DB::connection('estes_care')->selectOne(DB::raw($query));

            if (empty($cek_jenis_obat)) {
                $jenis_obat = 'Obat Jadi';
            } else {
                $jenis_obat = 'Obat Racikan';
            }

            if (! empty($registrasi)) {
                DB::table('antrian_pasien')->insert([
                    'created_at' => now(),
                    'antrian_urutan_id' => $max_id,
                    'registrasi_id' => $registrasi->registrasi_id,
                    'no_mr' => $registrasi->no_mr,
                    'nama_pasien' => $registrasi->nama_pasien,
                    'nama_pegawai' => $registrasi->nama_pegawai,
                    'nama_bagian' => $registrasi->nama_bagian,
                    'jenis_obat' => $jenis_obat,
                ]);
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        $print = DB::table('antrian_urutan')
            ->join('antrian_detail', 'antrian_urutan.antrian_detail_id', '=', 'antrian_detail.id')
            ->join('antrian', 'antrian_detail.antrian_id', '=', 'antrian.id')
            ->leftJoin('antrian_pasien', 'antrian_urutan.id', '=', 'antrian_pasien.antrian_urutan_id')
            ->select(
                'antrian.nama AS nama_antrian',
                'antrian.detail',
                'antrian_detail.nama AS nama_antrian_detail',
                'antrian_detail.kode',
                'antrian_urutan.urutan',
                'antrian_pasien.nama_pasien',
                'antrian_pasien.nama_pegawai',
                'antrian_pasien.nama_bagian'
            )
            ->where('antrian_urutan.id', $max_id)
            ->first();

        return redirect()->route('antrian_urutan.penomoran', ['antrian_id' => $request->antrian_id])->with('status', ['success', 'Cetak bukti antrian', $print]);
    }

    public function cekNomor($registrasi)
    {
        $cek_nomor = DB::table('antrian_urutan')
            ->join('antrian_detail', 'antrian_urutan.antrian_detail_id', '=', 'antrian_detail.id')
            ->join('antrian_pasien', 'antrian_urutan.id', '=', 'antrian_pasien.antrian_urutan_id')
            ->select(
                'antrian_urutan.urutan',
                'antrian_detail.kode'
            )
            ->where('antrian_pasien.registrasi_id', $registrasi)
            ->first();

        if (! empty($cek_nomor->urutan) && ! empty($cek_nomor->kode)) {
            $response = $cek_nomor->urutan . $cek_nomor->kode;
        } else {
            $response = '';
        }

        return $response;
    }

    public function penomoranAddDetailResep($registrasi_id)
    {
        if (! empty($registrasi_id)) {
            DB::table('log_antrian_resep')->insert([
                'created_at' => now(),
                'registrasi_id' => $registrasi_id,
            ]);
        } else {
            DB::table('log_antrian_resep')->insert([
                'created_at' => now(),
                'registrasi_id' => null,
            ]);
        }

        $cek_double = DB::table('antrian_pasien')
            ->where('registrasi_id', $registrasi_id)
            ->whereNull('deleted_at')
            ->first();

        if (empty($cek_double)) {
            $cek_bagian = DB::connection('estes_care')
                ->table('registrasi')
                ->join('registrasi_detail', 'registrasi.registrasi_id', '=', 'registrasi_detail.registrasi_id')
                ->join('bagian', 'registrasi_detail.bagian_id', '=', 'bagian.bagian_id')
                ->select('registrasi.registrasi_id', 'bagian.bagian_id')
                ->where('registrasi.registrasi_id', $registrasi_id)
                ->where('bagian.referensi_bagian', 1)
                ->first();

            if ($cek_bagian->bagian_id == 36) {
                $cek_aktif = DB::table('antrian')
                    ->where('id', 5)
                    ->first();
                if ($cek_aktif->flag_aktif == 1) {
                    $antrian_detail_id = 9;
                } else {
                    $antrian_detail_id = 2;
                }
            } else {
                $antrian_detail_id = 2;
            }

            $urutan_max = DB::table('antrian_urutan')
                ->where('antrian_detail_id', $antrian_detail_id)
                ->whereDate('check_in', date('Y-m-d'))
                ->max('urutan');
            DB::beginTransaction();
            try {
                $max_id = DB::table('antrian_urutan')->insertGetId([
                    'created_at' => now(),
                    'check_in' => now(),
                    'antrian_detail_id' => $antrian_detail_id,
                    'urutan' => $urutan_max + 1,
                ]);

                $query = "SELECT
                            registrasi.registrasi_id,
                            pasien.no_mr,
                            pasien.nama_pasien,
                            pasien.tgl_lahir::date AS tanggal_lahir,
                            users.nama_pegawai,
                            bagian.nama_bagian
                        FROM
                            pasien
                        JOIN registrasi ON
                            pasien.pasien_id = registrasi.pasien_id
                        JOIN registrasi_detail ON
                            registrasi.registrasi_id = registrasi_detail.registrasi_id
                        JOIN penanggung_rawat ON
                            registrasi.registrasi_id = penanggung_rawat.registrasi_id
                        JOIN users ON
                            penanggung_rawat.rawat_user_id = users.user_id
                        JOIN bagian ON
                            registrasi_detail.bagian_id = bagian.bagian_id
                        WHERE
                            registrasi.status_batal IS NULL
                            AND registrasi_detail.status_batal IS NULL
                            AND bagian.referensi_bagian = 1
                            AND registrasi.registrasi_id = $registrasi_id";
                $registrasi = DB::connection('estes_care')->selectOne(DB::raw($query));

                $query = "SELECT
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
                            AND registrasi.registrasi_id = $registrasi_id";
                $cek_jenis_obat = DB::connection('estes_care')->selectOne(DB::raw($query));

                if (empty($cek_jenis_obat)) {
                    $jenis_obat = 'Obat Jadi';
                } else {
                    $jenis_obat = 'Obat Racikan';
                }

                if (! empty($registrasi)) {
                    DB::table('antrian_pasien')->insert([
                        'created_at' => now(),
                        'antrian_urutan_id' => $max_id,
                        'registrasi_id' => $registrasi->registrasi_id,
                        'no_mr' => $registrasi->no_mr,
                        'nama_pasien' => $registrasi->nama_pasien,
                        'tgl_lahir' => $registrasi->tanggal_lahir,
                        'nama_pegawai' => $registrasi->nama_pegawai,
                        'nama_bagian' => $registrasi->nama_bagian,
                        'jenis_obat' => $jenis_obat,
                    ]);
                }

                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                throw $th;
            }
        }
    }

    public function perjanjian($antrian_id)
    {
        if (session('antrian_loket_id') == null) {
            $loket_aktif = DB::table('antrian_loket')->where('antrian_id', $antrian_id)->orderBy('nama')->value('id');
            session(['antrian_loket_id' => $loket_aktif]);
        }

        $antrian = DB::table('antrian')
            ->where('id', $antrian_id)
            ->first();

        $list_antrian_loket = DB::table('antrian_loket')
            ->select('id', 'nama')
            ->where('antrian_id', $antrian_id)
            ->whereNull('deleted_at')
            ->orderBy('nama')
            ->get();

        $tanggal_awal = Carbon::now()->subMonths(1);
        $tanggal_akhir = Carbon::now()->addMonths(4);

        $riwayat = DB::table('perjanjian')
            ->groupBy(['day', 'month', 'year'])
            ->selectRaw('DAY(perjanjian.tanggal_perjanjian) as day, MONTH(perjanjian.tanggal_perjanjian) as month, YEAR(perjanjian.tanggal_perjanjian) as year,count(id) as jumlah')
            ->whereBetween('tanggal_perjanjian', [$tanggal_awal, $tanggal_akhir])
            ->distinct()->get();
        $riwayat_perjanjian = [];

        foreach ($riwayat as $key => $value) {
            $riwayat_perjanjian[$value->year][$value->month][$value->day] = $value->jumlah;
        }
        $tanggal_merah = DB::connection('estes_care')->select(DB::raw("SELECT * FROM tanggal_merah WHERE tanggal_libur BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND deleted_at is null"));
        foreach ($tanggal_merah as $value) {
            $tanggal = (int) date('d', strtotime($value->tanggal_libur));
            $bulan = (int) date('m', strtotime($value->tanggal_libur));
            $tahun = (int) date('Y', strtotime($value->tanggal_libur));
            $riwayat_perjanjian[$tahun][$bulan][$tanggal] = 'M';
        }

        // dd($riwayat_perjanjian);
        return view('antrian_urutan/perjanjian', compact('antrian', 'list_antrian_loket', 'riwayat_perjanjian'));
    }

    public function perjanjian_radiologi()
    {
        $bagian = DB::connection('estes_care')->select(DB::raw('SELECT * FROM bagian WHERE referensi_id in (7,8,10)'));

        return view('antrian_urutan/perjanjian_radiologi', compact('bagian'));
    }

    public function pemanggilan($antrian_id)
    {
        if (session('antrian_loket_id') == null) {
            $loket_aktif = DB::table('antrian_loket')->where('antrian_id', $antrian_id)->orderBy('nama')->value('id');
            session(['antrian_loket_id' => $loket_aktif]);
        }

        $antrian = DB::table('antrian')
            ->where('id', $antrian_id)
            ->first();

        $list_antrian_loket = DB::table('antrian_loket')
            ->select('id', 'nama')
            ->where('antrian_id', $antrian_id)
            ->whereNull('deleted_at')
            ->orderBy('nama')
            ->get();

        return view('antrian_urutan/pemanggilan', compact('antrian', 'list_antrian_loket'));
    }

    public function pemanggilanLoket($antrian_id, $id)
    {
        session(['antrian_loket_id' => $id]);

        return redirect()->route('antrian_urutan.pemanggilan', ['antrian_id' => $antrian_id]);
    }

    public function pemanggilanRefresh($antrian_id)
    {
        $antrian = DB::table('antrian')
            ->where('id', $antrian_id)
            ->first();

        $list_antrian_detail = DB::table('antrian_detail')
            ->select('id', 'nama', 'kode')
            ->where('antrian_id', $antrian_id)
            ->whereNull('deleted_at')
            ->orderBy('kode')
            ->get();

        $list_antrian_urutan = DB::table('antrian_urutan')
            ->leftJoin('antrian_pasien', 'antrian_urutan.id', '=', 'antrian_pasien.antrian_urutan_id')
            ->select(
                'antrian_urutan.id',
                'antrian_urutan.antrian_detail_id',
                'antrian_urutan.check_in',
                'antrian_urutan.check_out',
                'antrian_urutan.urutan',
                'antrian_pasien.no_mr',
                'antrian_pasien.nama_pasien',
                'antrian_pasien.tgl_lahir',
                'antrian_pasien.nama_bagian',
                'antrian_pasien.checkin',
                'antrian_pasien.jenis_obat'
            )
            ->whereDate('check_in', date('Y-m-d'))
            ->orderBy('check_out')
            ->orderBy('urutan')
            ->get();

        // dd($list_antrian_detail,$list_antrian_urutan);

        return view('antrian_urutan/list_antrian', compact('antrian', 'list_antrian_detail', 'list_antrian_urutan'));
    }

    public function pemanggilanCetak($antrian_urutan_id)
    {
        $list_antrian_urutan = DB::table('antrian_urutan')
            ->leftJoin('antrian_pasien', 'antrian_urutan.id', '=', 'antrian_pasien.antrian_urutan_id')
            ->join('antrian_detail', 'antrian_urutan.antrian_detail_id', '=', 'antrian_detail.id')
            ->join('antrian', 'antrian_detail.antrian_id', '=', 'antrian.id')
            ->select(
                'antrian_urutan.id',
                'antrian_urutan.antrian_detail_id',
                'antrian_urutan.check_in',
                'antrian_urutan.check_out',
                'antrian_urutan.urutan',
                'antrian_detail.kode',
                'antrian_pasien.no_mr',
                'antrian_pasien.nama_pasien',
                'antrian_pasien.nama_pegawai',
                'antrian_pasien.nama_bagian',
                'antrian.nama AS nama_antrian',
                'antrian_detail.nama AS nama_antrian_detail'
            )
            ->where('antrian_urutan.id', $antrian_urutan_id)
            ->first();

        return $list_antrian_urutan;
    }

    public function perjanjianRefresh()
    {
        $tanggal_awal = date('Y-m-d 00:00:00');
        $tanggal_akhir = date('Y-m-d 23:59:59');
        if (isset($_GET['tgl_awal'])) {
            $tanggal_awal = date('Y-m-d 00:00:00', strtotime($_GET['tgl_awal']));
            $tanggal_akhir = date('Y-m-d 23:59:59', strtotime($_GET['tgl_akhir']));
        }

        $query = "SELECT
                        distinct 
                        r.tanggal_masuk,
                        r.jenis_rawat,
                        p.nama as nama_pasien,
                        pl.created_at as dibuat_pada,
                        p.no_mr,
                        pl.id,
                        b.nama as nama_bagian,
                        b.id as bagian_id,
                        pl.created_by as dibuat_oleh,
                        p.tanggal_lahir,
                        r.id as registrasi_id,
                        pl.tgl_pemeriksaan
                    from
                        pemesanan_laboratorium pl
                    join registrasi r on
                        pl.registrasi_id = r.id
                    join pasien p on
                        p.id = r.pasien_id
                    join bagian b on
                        b.id = pl.bagian_id 
                        -- and b.referensi_id IN (1,2,3,9)
                    where pl.created_at between '$tanggal_awal' and '$tanggal_akhir'
                    and pl.deleted_at is null 
                    -- and pl.pasien_id = '97646'
                        ";
        // echo($query);
        $pemesanan_lab = DB::connection('estes_care')->select(DB::raw($query));
        $data = [];
        foreach ($pemesanan_lab as $item) {
            $tgl_masuk = date('Y-m-d 23:59:59', strtotime($item->dibuat_pada));
            $pemesanan_lab_id = $item->id;
            $jenis_rawat = $item->jenis_rawat;
            $input_user_id = $item->dibuat_oleh ?? 0;
            $tgl_lahir = date('d-m-Y', strtotime($item->tanggal_lahir));
            $tgl_pemeriksaan = date('d-m-Y', strtotime($item->tgl_pemeriksaan));
            $no_mr = $item->no_mr;
            $query1 = "SELECT nama_tindakan FROM pemesanan_laboratorium_detail WHERE pemesanan_laboratorium_id='$pemesanan_lab_id'";
            $jenis_pemeriksaan = DB::connection('estes_care')->select(DB::raw($query1));
            $jenis_periksa_lab = '';
            foreach ($jenis_pemeriksaan as $periksa) {
                $jenis_periksa_lab .= $periksa->nama_tindakan . ', ';
            }
            $query2 = "SELECT
                            r.id,
                            r.tanggal_masuk,
                            b.nama as nama_bagian
                        from
                            registrasi r
                        join registrasi_detail rd on
                            r.id = rd.registrasi_id
                        join bagian b on
                            b.id = rd.bagian_id
                            and b.referensi_id = 1
                        where r.deleted_at is null
                        AND rd.deleted_at is null
                        AND r.pasien_id = $no_mr
                        and r.tanggal_masuk > '$tgl_masuk'
                        -- and case
                        --     when ('$jenis_rawat' = 'RJ')
                        --         then r.created_by = '$input_user_id'
                        --     else 
                        --         r.created_by = r.created_by
                        -- end 
                        order by r.tanggal_masuk ";
            $kontrol_berikutnya = DB::connection('estes_care')->select(DB::raw($query2));
            // dd($kontrol_berikutnya);
            $data[$item->id] = [
                'registrasi_id' => $item->id,
                'nama_pasien' => $item->nama_pasien,
                'tgl_lahir' => $tgl_lahir,
                'tgl_pemeriksaan' => $tgl_pemeriksaan,
                'no_mr' => $item->no_mr,
                'nama_bagian' => $item->nama_bagian,
                'input_time' => $item->dibuat_pada,
                'jenis_periksa_lab' => $jenis_periksa_lab,
                'kunjungan_selanjutnya' => $kontrol_berikutnya,
            ];
            // if (!empty($kontrol_berikutnya[0])) {
            //     $data[$item->id]['kunjungan_selanjutnya'] = $kontrol_berikutnya;
            // }
            // dd($data);
        }

        $tanggal_merah_db = DB::connection('estes_care')->select(DB::raw("SELECT tanggal FROM hari_libur WHERE tanggal >= '$tanggal_awal' AND deleted_at is null"));
        $tanggal_merah = [];
        foreach ($tanggal_merah_db as $t) {
            $tanggal_merah[] = date('Y-m-d', strtotime($t->tanggal));
        }

        return view('antrian_urutan/list_perjanjian', compact('data', 'tanggal_merah'));
    }

    public function perjanjianRadiologiRefresh()
    {
        $tanggal_awal = date('Y-m-d 00:00:00');
        $tanggal_akhir = date('Y-m-d 23:59:59');
        $bagian = '';
        if (isset($_GET['tgl_awal'])) {
            $tanggal_awal = date('Y-m-d 00:00:00', strtotime($_GET['tgl_awal']));
            $tanggal_akhir = date('Y-m-d 23:59:59', strtotime($_GET['tgl_akhir']));
            if (! empty($_GET['bagian'])) {
                if ($_GET['bagian'] != 'ALL') {
                    $bagian = ' AND pemesanan_radiologi.bagian_id = ' . $_GET['bagian'];
                }
            }
        }

        // $query =   "select
        //                 p.nama_pasien,
        //                 p.tgl_lahir,
        //                 p.no_mr,
        //                 r.jenis_rawat,
        //                 r.registrasi_id,
        //                 or2.input_time,
        //                 or2.order_rad_id,
        //                 or2.input_user_id,
        //                 or2.tgl_order_rad,
        //                 b.nama_bagian,
        //                 r.tgl_masuk
        //             from
        //                 order_rad or2
        //             join registrasi_detail rd on
        //                 or2.registrasi_detail_id = rd.registrasi_detail_id
        //                 and rd.status_batal is null
        //             join registrasi r on
        //                 rd.registrasi_id = r.registrasi_id
        //             join pasien p on
        //                 p.pasien_id = r.pasien_id
        //             join registrasi_detail rd2 on
        //                 rd2.registrasi_id =
        //                 case
        //                     when (r.referensi_registrasi_id > 0
        //                         and r.jenis_rawat = 'RJ')
        //                 then r.referensi_registrasi_id
        //                     else r.registrasi_id
        //                 end
        //                 and rd2.status_batal is null
        //             join bagian b on
        //                 rd2.bagian_id = b.bagian_id
        //                 and b.referensi_bagian in (1, 2)
        //             where
        //                 or2.jenis_rawat not in ('RI', 'IGD')
        //                 and or2.status_batal is null
        //                 -- and or2.bagian_id = 7
        //                 and or2.input_time between '$tanggal_awal' AND '$tanggal_akhir' ";
        $query = "SELECT
                        p.nama_pasien,
                        p.tgl_lahir,
                        p.no_mr,
                        p.no_hp,
                        r.jenis_rawat,
                        r.registrasi_id,
                        or2.input_time,
                        or2.order_rad_id,
                        or2.input_user_id,
                        or2.tgl_order_rad,
                        b.nama_bagian,
                        b2.nama_bagian as bagian_tindakan,
                        r.tgl_masuk,
                        rd.registrasi_detail_id 
                    from
                        order_rad or2
                    join registrasi_detail rd on
                        or2.registrasi_detail_id = rd.registrasi_detail_id
                        and rd.status_batal is null
                    join registrasi r on
                        rd.registrasi_id = r.registrasi_id
                        and r.status_batal is null
                    join pasien p on
                        p.pasien_id = r.pasien_id
                    join registrasi_detail rd2 on
                        rd2.registrasi_id = 
                        case
                            when (r.referensi_registrasi_id > 0
                                and r.jenis_rawat = 'RJ')
                                    then r.referensi_registrasi_id
                            else r.registrasi_id
                        end
                        and rd2.status_batal is null
                    join bagian b on
                        rd2.bagian_id = b.bagian_id
                        and b.referensi_bagian in (1, 2)
                    join bagian b2  on
                        or2.bagian_id = b2.bagian_id
                    left join hasil_rad_foto hrf 
                        on or2.registrasi_detail_id = hrf.registrasi_detail_id
                        and hrf.status_batal is null
                    where
                        or2.jenis_rawat not in ('RI', 'IGD')
                        and or2.status_batal is null
                        and hrf.hasil_rad_foto_id is null
                        and or2.input_time between '$tanggal_awal' AND '$tanggal_akhir'
                        " . $bagian . ' 
                        order by or2.order_rad_id desc';
        // echo($query);
        $order_rad = DB::connection('estes_care')->select(DB::raw($query));
        $data = [];
        // dd($order_rad);
        foreach ($order_rad as $item) {
            $tgl_masuk = date('Y-m-d 23:59:59', strtotime($item->input_time));
            $order_rad_id = $item->order_rad_id;
            $jenis_rawat = $item->jenis_rawat;
            $input_user_id = $item->input_user_id;
            $tgl_lahir = date('d-m-Y', strtotime($item->tgl_lahir));
            $no_mr = $item->no_mr;
            $query1 = "SELECT nama_tindakan FROM order_rad_detail WHERE order_rad_id='$order_rad_id'";
            $jenis_pemeriksaan = DB::connection('estes_care')->select(DB::raw($query1));
            $jenis_periksa_rad = '';
            foreach ($jenis_pemeriksaan as $periksa) {
                $jenis_periksa_rad .= $periksa->nama_tindakan . ', ';
            }
            $query2 = "select 
                            r.registrasi_id,
                            r.tgl_masuk,
                            b.nama_bagian
                        from
                            registrasi r
                        join registrasi_detail rd on
                            r.registrasi_id = rd.registrasi_id
                            and rd.status_batal is null
                        join bagian b on
                            rd.bagian_id = b.bagian_id
                            and b.referensi_bagian = 1
                        where r.tgl_masuk > '$tgl_masuk'
                    and r.pasien_id = '$no_mr'
                    and case
                        when ('$jenis_rawat' = 'RJ')
                            then r.input_user_id = '$input_user_id'
                        else 
                        	r.input_user_id = r.input_user_id
                    end 
                    and r.status_batal is null
                    order by r.tgl_masuk";
            $kontrol_berikutnya = DB::connection('estes_care')->select(DB::raw($query2));
            // if (!empty($kontrol_berikutnya[0])) {
            $data[] = [
                'registrasi_id' => $item->registrasi_id,
                'nama_pasien' => $item->nama_pasien,
                'tgl_lahir' => $tgl_lahir,
                'no_mr' => $item->no_mr,
                'no_hp' => $item->no_hp,
                'nama_bagian' => $item->nama_bagian,
                'bagian_tindakan' => $item->bagian_tindakan,
                'input_time' => $item->input_time,
                'jenis_periksa_rad' => $jenis_periksa_rad,
                'kunjungan_selanjutnya' => $kontrol_berikutnya,
            ];
            // }else{

            // }
        }
        // dump($order_rad);

        // dd($order_rad);

        return view('antrian_urutan/list_perjanjian_radiologi', compact('data'));
    }

    public function pemanggilanLagi($antrian_id, $id)
    {
        if (session('antrian_loket_id') == null) {
            return redirect()->route('antrian_urutan.pemanggilan', ['antrian_id' => $antrian_id])->with('status', ['error', 'Sesi habis, silahkan pilih loket']);
        }
        DB::table('antrian_urutan')
            ->where('id', $id)
            ->update([
                'antrian_loket_id' => session('antrian_loket_id'),
                'check_out' => now(),
                'panggil' => 1,
            ]);

        return redirect()->route('antrian_urutan.pemanggilan', ['antrian_id' => $antrian_id])->with('status', ['success', 'Menunggu pemanggilan']);
    }

    public function pemanggilanUlang($antrian_id, $id)
    {
        if (session('antrian_loket_id') == null) {
            return redirect()->route('antrian_urutan.pemanggilan', ['antrian_id' => $antrian_id])->with('status', ['error', 'Sesi habis, silahkan pilih loket']);
        }
        DB::table('antrian_urutan')
            ->where('id', $id)
            ->update([
                'antrian_loket_id' => session('antrian_loket_id'),
                'panggil' => 1,
            ]);

        return redirect()->route('antrian_urutan.pemanggilan', ['antrian_id' => $antrian_id])->with('status', ['success', 'Menunggu pemanggilan']);
    }

    public function tampilan($antrian_id)
    {
        if (in_array((int) $antrian_id, [1, 5], true)) {
            return redirect()->route('antrian_farmasi.tampilan');
        }

        $tanggal = Carbon::now()->isoFormat('dddd, D MMMM Y');

        $antrian = DB::table('antrian')
            ->where('id', $antrian_id)
            ->first();

        $list_antrian_loket = DB::table('antrian_loket')
            ->select('id', 'nama')
            ->where('antrian_id', $antrian_id)
            ->whereNull('deleted_at')
            ->orderBy('nama')
            ->get();

        $list_video_edukasi = DB::table('video_edukasi')
            ->select('tipe', 'url')
            ->where('flag_aktif', 1)
            ->whereNull('deleted_at')
            ->orderBy('urutan')
            ->orderBy('judul')
            ->get();

        return view('antrian_urutan/tampilan', compact('tanggal', 'antrian', 'list_antrian_loket', 'list_video_edukasi'));
    }

    public function antrianTerakhir($antrian_id)
    {
        $panggil_dong = DB::table('antrian_urutan')
            ->leftJoin('antrian_pasien', 'antrian_urutan.id', '=', 'antrian_pasien.antrian_urutan_id')
            ->join('antrian_detail', 'antrian_urutan.antrian_detail_id', '=', 'antrian_detail.id')
            ->join('antrian_loket', 'antrian_urutan.antrian_loket_id', '=', 'antrian_loket.id')
            ->select(
                'antrian_detail.kode',
                'antrian_urutan.id',
                'antrian_urutan.urutan',
                'antrian_urutan.panggil',
                'antrian_urutan.antrian_loket_id',
                'antrian_loket.nama AS loket',
                'antrian_pasien.no_mr',
                'antrian_pasien.nama_pasien',
                'antrian_pasien.nama_pegawai',
                'antrian_pasien.nama_bagian'
            )
            ->whereDate('check_in', date('Y-m-d'))
            ->where('panggil', '2')
            ->where('antrian_detail.antrian_id', $antrian_id)
            ->orderByDesc('urutan')
            ->orderByDesc('kode')
            ->first();

        if (isset($panggil_dong->urutan)) {
            $kode = $panggil_dong->kode;
            $id = $panggil_dong->id;
            $urutan = $panggil_dong->urutan;
            $panggil = 1;
            $antrian_loket_id = $panggil_dong->antrian_loket_id;
            $loket = $panggil_dong->loket;
            $no_mr = $panggil_dong->no_mr;
            $nama_pasien = $panggil_dong->nama_pasien;
            $nama_pegawai = $panggil_dong->nama_pegawai;
            $nama_bagian = $panggil_dong->nama_bagian;
        } else {
            $kode = 0;
            $id = 0;
            $urutan = 0;
            $panggil = 0;
            $antrian_loket_id = 0;
            $loket = 0;
            $no_mr = '-';
            $nama_pasien = '-';
            $nama_pegawai = '-';
            $nama_bagian = '-';
        }

        return response()->json([
            'kode' => $kode,
            'id' => $id,
            'urutan' => $urutan,
            'panggil' => $panggil,
            'antrian_loket_id' => $antrian_loket_id,
            'loket' => $loket,
            'no_mr' => $no_mr,
            'nama_pasien' => $nama_pasien,
            'nama_pegawai' => $nama_pegawai,
            'nama_bagian' => $nama_bagian,
        ]);
    }

    public function tampilanCheck($antrian_id)
    {
        $panggil_dong = DB::table('antrian_urutan')
            ->leftJoin('antrian_pasien', 'antrian_urutan.id', '=', 'antrian_pasien.antrian_urutan_id')
            ->join('antrian_detail', 'antrian_urutan.antrian_detail_id', '=', 'antrian_detail.id')
            ->join('antrian_loket', 'antrian_urutan.antrian_loket_id', '=', 'antrian_loket.id')
            ->select(
                'antrian_detail.kode',
                'antrian_urutan.id',
                'antrian_urutan.urutan',
                'antrian_urutan.panggil',
                'antrian_urutan.antrian_loket_id',
                'antrian_loket.nama AS loket',
                'antrian_pasien.no_mr',
                'antrian_pasien.nama_pasien',
                'antrian_pasien.nama_pegawai',
                'antrian_pasien.nama_bagian'
            )
            ->whereDate('check_in', date('Y-m-d'))
            ->where('panggil', '1')
            ->where('antrian_detail.antrian_id', $antrian_id)
            ->orderBy('urutan')
            ->orderBy('kode')
            ->first();

        if (isset($panggil_dong->urutan)) {
            $kode = $panggil_dong->kode;
            $id = $panggil_dong->id;
            $urutan = $panggil_dong->urutan;
            $panggil = 1;
            $antrian_loket_id = $panggil_dong->antrian_loket_id;
            $loket = $panggil_dong->loket;
            $no_mr = $panggil_dong->no_mr;
            $nama_pasien = $panggil_dong->nama_pasien;
            $nama_pegawai = $panggil_dong->nama_pegawai;
            $nama_bagian = $panggil_dong->nama_bagian;
        } else {
            $kode = 0;
            $id = 0;
            $urutan = 0;
            $panggil = 0;
            $antrian_loket_id = 0;
            $loket = 0;
            $no_mr = '-';
            $nama_pasien = '-';
            $nama_pegawai = '-';
            $nama_bagian = '-';
        }

        return response()->json([
            'kode' => $kode,
            'id' => $id,
            'urutan' => $urutan,
            'panggil' => $panggil,
            'antrian_loket_id' => $antrian_loket_id,
            'loket' => $loket,
            'no_mr' => $no_mr,
            'nama_pasien' => $nama_pasien,
            'nama_pegawai' => $nama_pegawai,
            'nama_bagian' => $nama_bagian,
        ]);
    }

    public function tampilanUpdate(Request $request)
    {
        DB::table('antrian_urutan')
            ->where('id', $request->id)
            ->update([
                'panggil' => 2,
            ]);
    }

    // public function laporanForm()
    // {
    //     $tgl_awal = date('Y-m-d');
    //     $tgl_akhir = date('Y-m-d');

    //     return view('antrian_urutan/laporan_form', compact('tgl_awal', 'tgl_akhir'));
    // }

    // public function laporanHasil(Request $request)
    // {
    //     $tgl_awal = $request->tgl_awal;
    //     $tgl_akhir = $request->tgl_akhir;

    //     $list_antrian = DB::table('antrian_urutan')
    //         ->select('registrasi_id', 'check_in', 'check_out', 'nama_pasien', 'no_mr', 'urutan', 'jenis', DB::raw('TIMESTAMPDIFF(MINUTE, check_in, check_out) AS waktu_tunggu'))
    //         ->whereRaw('CAST(check_in AS DATE) BETWEEN ? AND ?', [$tgl_awal, $tgl_akhir])
    //         ->orderBy('check_in')
    //         ->orderBy('jenis')
    //         ->orderBy('urutan')
    //         ->get();

    //     $list_dispense = DB::connection('estes_care')
    //         ->table('peresepan_obat_dispense')
    //         ->join('peresepan_obat_detail', 'peresepan_obat_dispense.peresepan_obat_detail_id', '=', 'peresepan_obat_detail.peresepan_obat_detail_id')
    //         ->join('peresepan_obat', 'peresepan_obat_detail.peresepan_obat_id', '=', 'peresepan_obat.peresepan_obat_id')
    //         ->join('registrasi_detail', 'peresepan_obat.registrasi_detail_id', '=', 'registrasi_detail.registrasi_detail_id')
    //         ->select(
    //             'registrasi_id',
    //             'peresepan_obat_dispense.input_time AS tgl_dispense',
    //             DB::raw("(CASE WHEN peresepan_obat_detail.obat_racikan IS NOT NULL THEN 'Racikan' ELSE '' END) AS jenis_obat")
    //         )
    //         ->whereRaw('CAST(peresepan_obat_dispense.input_time AS DATE) BETWEEN ? AND ?', [$tgl_awal, $tgl_akhir])
    //         ->distinct()
    //         ->get();

    //     return view('antrian_urutan/laporan_hasil', compact('list_antrian', 'list_dispense', 'tgl_awal', 'tgl_akhir'));
    // }

    // public function export(Request $request)
    // {
    //     return Excel::download(new LaporanHasil($request->tgl_awal, $request->tgl_akhir), 'Laporan Waktu Tunggu.xlsx');
    // }
}
