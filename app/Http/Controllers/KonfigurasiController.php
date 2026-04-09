<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KonfigurasiController extends Controller
{

public function __construct()
    {
        // Middleware closure untuk cek session login konfigurasi
        $this->middleware(function ($request, $next) {
            if (!session('is_konfigurasi_login')) {
                return redirect()->route('login.konfigurasi');
            }
            return $next($request);
        });
    }
    public function index()
    {
        $list_antrian = DB::table('antrian')
            ->select('id', 'nama', 'detail', 'flag_aktif')
            ->whereNull('deleted_at')
            ->orderBy('nama')
            ->get();
        $list_antrian_dokter = DB::table('antrian_dokter')
            ->select('id', 'nama', 'detail', 'flag_aktif')
            ->whereNull('deleted_at')
            ->orderBy('nama')
            ->get();
        $dokter = DB::connection('estes_care')
            ->table('pegawai')
            ->whereNull('deleted_at')
            ->pluck('nama', 'id')
            ->toArray();
        return view('konfigurasi.index', compact('list_antrian','list_antrian_dokter','dokter'));
    }

    public function form(Request $request)
    {
        if ($request->action == 'create') {
            $action = route('konfigurasi.store');
            $border = 'border-primary';
            $antrian = NULL;
        }
        if ($request->action == 'edit') {
            $action = route('konfigurasi.update');
            $border = 'border-warning';
            $antrian = DB::table('antrian')
                ->select('id', 'nama', 'detail', 'flag_aktif')
                ->where('id', $request->id)
                ->first();
        }
        return view('konfigurasi.form', compact('action', 'border', 'antrian'));
    }

    public function store(Request $request)
    {
        DB::table('antrian')->insert([
            'nama' => $request->nama,
            'detail' => $request->detail ?? NULL,
            'flag_aktif' => $request->flag_aktif ?? NULL,
            'created_at' => now()
        ]);
        return redirect()->route('konfigurasi.index')->with('status', ['success', 'Data berhasil disimpan']);
    }

    public function update(Request $request)
    {
        DB::table('antrian')
            ->where('id', $request->id)
            ->update([
                'nama' => $request->nama,
                'detail' => $request->detail ?? NULL,
                'flag_aktif' => $request->flag_aktif ?? NULL,
                'updated_at' => now()
            ]);
        return redirect()->route('konfigurasi.index')->with('status', ['success', 'Data berhasil diubah']);
    }

    public function destroy(Request $request)
    {
        DB::table('antrian')
            ->where('id', $request->id)
            ->update([
                'deleted_at' => now()
            ]);
        return redirect()->route('konfigurasi.index')->with('status', ['success', 'Data berhasil dihapus']);
    }

    public function formDokter(Request $request)
    {
        $dokter = DB::connection('estes_care')->table('pegawai')->whereNull('deleted_at')->get();
        if ($request->action == 'create') {
            $action = route('konfigurasi.storeDokter');
            $border = 'border-primary';
            $antrian = NULL;
        }
        if ($request->action == 'edit') {
            $action = route('konfigurasi.updateDokter');
            $border = 'border-warning';
            $antrian = DB::table('antrian_dokter')
                ->select('id', 'nama', 'detail', 'flag_aktif')
                ->where('id', $request->id)
                ->first();
        }
        return view('konfigurasi.form_dokter', compact('action', 'border', 'antrian','dokter'));
    }

    public function storeDokter(Request $request)
    {
        $arr_detail = $request->detail;
        $detail = is_array($arr_detail) ? implode("|", $arr_detail) : '';

        DB::table('antrian_dokter')->insert([
            'nama' => $request->nama,
            'detail' => $detail ?? null,
            'flag_aktif' => $request->flag_aktif ?? NULL,
            'created_at' => now()
        ]);
        return redirect()->route('konfigurasi.index')->with('status', ['success', 'Data berhasil disimpan']);
    }

    public function updateDokter(Request $request)
    {
        $arr_detail = $request->detail;
        $detail = is_array($arr_detail) ? implode("|", $arr_detail) : '';
        DB::table('antrian_dokter')
            ->where('id', $request->id)
            ->update([
                'nama' => $request->nama,
                'detail' => $detail ?? NULL,
                'flag_aktif' => $request->flag_aktif ?? NULL,
                'updated_at' => now()
            ]);
        return redirect()->route('konfigurasi.index')->with('status', ['success', 'Data berhasil diubah']);
    }

    public function destroyDokter(Request $request)
    {
        DB::table('antrian_dokter')
            ->where('id', $request->id)
            ->update([
                'deleted_at' => now()
            ]);
        return redirect()->route('konfigurasi.index')->with('status', ['success', 'Data berhasil dihapus']);
    }

    public function detail($antrian_id)
    {
        $antrian = DB::table('antrian')
            ->where('id', $antrian_id)
            ->value('nama');
        $list_antrian_detail = DB::table('antrian_detail')
            ->select('id', 'nama', 'kode')
            ->where('antrian_id', $antrian_id)
            ->whereNull('deleted_at')
            ->orderBy('kode')
            ->get();
        return view('konfigurasi.detail', compact('antrian_id', 'antrian', 'list_antrian_detail'));
    }

    public function formDetail(Request $request)
    {
        if ($request->action == 'create') {
            $action = route('konfigurasi.store_detail');
            $border = 'border-primary';
            $antrian_id = $request->antrian_id;
            $antrian_detail = NULL;
        }
        if ($request->action == 'edit') {
            $action = route('konfigurasi.update_detail');
            $border = 'border-warning';
            $antrian_id = $request->antrian_id;
            $antrian_detail = DB::table('antrian_detail')
                ->select('id', 'nama', 'kode')
                ->where('id', $request->id)
                ->first();
        }
        return view('konfigurasi.form_detail', compact('action', 'border', 'antrian_id', 'antrian_detail'));
    }

    public function storeDetail(Request $request)
    {
        DB::table('antrian_detail')->insert([
            'antrian_id' => $request->antrian_id,
            'nama' => $request->nama,
            'kode' => $request->kode,
            'created_at' => now()
        ]);
        return redirect()->route('konfigurasi.detail', ['antrian_id' => $request->antrian_id])->with('status', ['success', 'Data berhasil disimpan']);
    }

    public function updateDetail(Request $request)
    {
        DB::table('antrian_detail')
            ->where('id', $request->id)
            ->update([
                'nama' => $request->nama,
                'kode' => $request->kode,
                'updated_at' => now()
            ]);
        return redirect()->route('konfigurasi.detail', ['antrian_id' => $request->antrian_id])->with('status', ['success', 'Data berhasil diubah']);
    }

    public function destroyDetail(Request $request)
    {
        DB::table('antrian_detail')
            ->where('id', $request->id)
            ->update([
                'deleted_at' => now()
            ]);
        return redirect()->route('konfigurasi.detail', ['antrian_id' => $request->antrian_id])->with('status', ['success', 'Data berhasil dihapus']);
    }

    public function loket($antrian_id)
    {
        $antrian = DB::table('antrian')
            ->where('id', $antrian_id)
            ->value('nama');
        $list_antrian_loket = DB::table('antrian_loket')
            ->select('id', 'nama')
            ->where('antrian_id', $antrian_id)
            ->whereNull('deleted_at')
            ->orderBy('nama')
            ->get();
        return view('konfigurasi.loket', compact('antrian_id', 'antrian', 'list_antrian_loket'));
    }

    public function formLoket(Request $request)
    {
        if ($request->action == 'create') {
            $action = route('konfigurasi.store_loket');
            $border = 'border-primary';
            $antrian_id = $request->antrian_id;
            $antrian_loket = NULL;
        }
        if ($request->action == 'edit') {
            $action = route('konfigurasi.update_loket');
            $border = 'border-warning';
            $antrian_id = $request->antrian_id;
            $antrian_loket = DB::table('antrian_loket')
                ->select('id', 'nama')
                ->where('id', $request->id)
                ->first();
        }
        return view('konfigurasi.form_loket', compact('action', 'border', 'antrian_id', 'antrian_loket'));
    }

    public function storeLoket(Request $request)
    {
        DB::table('antrian_loket')->insert([
            'antrian_id' => $request->antrian_id,
            'nama' => $request->nama,
            'created_at' => now()
        ]);
        return redirect()->route('konfigurasi.loket', ['antrian_id' => $request->antrian_id])->with('status', ['success', 'Data berhasil disimpan']);
    }

    public function updateLoket(Request $request)
    {
        DB::table('antrian_loket')
            ->where('id', $request->id)
            ->update([
                'nama' => $request->nama,
                'updated_at' => now()
            ]);
        return redirect()->route('konfigurasi.loket', ['antrian_id' => $request->antrian_id])->with('status', ['success', 'Data berhasil diubah']);
    }

    public function destroyLoket(Request $request)
    {
        DB::table('antrian_loket')
            ->where('id', $request->id)
            ->update([
                'deleted_at' => now()
            ]);
        return redirect()->route('konfigurasi.loket', ['antrian_id' => $request->antrian_id])->with('status', ['success', 'Data berhasil dihapus']);
    }
}
