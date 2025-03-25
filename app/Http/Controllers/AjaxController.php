<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AjaxController extends Controller
{
    public function CariPasien(Request $request)
    {
        $no_mr = $request->param;

        $list_pasien = DB::connection('estes_care')
            ->table('pasien')
            ->select(
                'pasien_id',
                'no_mr',
                'nama_pasien'
            )
            ->where('no_mr', 'like', '%' . $no_mr . '%')
            ->whereNull('status_batal')
            ->orderBy('pasien_id')
            ->limit(10)
            ->get();

        return view('ajax/cari_pasien', compact('list_pasien'));
    }
}
