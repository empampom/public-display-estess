<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class VideoEdukasiController extends Controller
{
    public function __construct()
    {
        // Middleware cek session login konfigurasi (sama dengan modul konfigurasi)
        $this->middleware(function ($request, $next) {
            if (!session('is_konfigurasi_login')) {
                return redirect()->route('login.konfigurasi');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $list_video = DB::table('video_edukasi')
            ->select('id', 'judul', 'tipe', 'url', 'urutan', 'flag_aktif')
            ->whereNull('deleted_at')
            ->orderBy('urutan')
            ->orderBy('judul')
            ->get();

        return view('video_edukasi.index', compact('list_video'));
    }

    public function form(Request $request)
    {
        if ($request->action == 'create') {
            $action = route('video_edukasi.store');
            $border = 'border-primary';
            $video = NULL;
        }
        if ($request->action == 'edit') {
            $action = route('video_edukasi.update');
            $border = 'border-warning';
            $video = DB::table('video_edukasi')
                ->select('id', 'judul', 'tipe', 'url', 'urutan', 'flag_aktif')
                ->where('id', $request->id)
                ->first();
        }
        return view('video_edukasi.form', compact('action', 'border', 'video'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'tipe' => 'required|in:youtube,file',
        ]);

        DB::table('video_edukasi')->insert([
            'judul' => $request->judul,
            'tipe' => $request->tipe,
            'url' => $this->resolveUrl($request),
            'urutan' => $request->urutan ?? 0,
            'flag_aktif' => $request->flag_aktif ?? 0,
            'created_at' => now(),
        ]);

        return redirect()->route('video_edukasi.index')->with('status', ['success', 'Data berhasil disimpan']);
    }

    public function update(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'tipe' => 'required|in:youtube,file',
        ]);

        $video = DB::table('video_edukasi')->where('id', $request->id)->first();

        $url = $this->resolveUrl($request, $video);

        // Hapus file lama jika diganti file baru
        if ($video && $video->tipe == 'file' && $url != $video->url) {
            $this->deleteFile($video->url);
        }

        DB::table('video_edukasi')
            ->where('id', $request->id)
            ->update([
                'judul' => $request->judul,
                'tipe' => $request->tipe,
                'url' => $url,
                'urutan' => $request->urutan ?? 0,
                'flag_aktif' => $request->flag_aktif ?? 0,
                'updated_at' => now(),
            ]);

        return redirect()->route('video_edukasi.index')->with('status', ['success', 'Data berhasil diubah']);
    }

    public function destroy(Request $request)
    {
        $video = DB::table('video_edukasi')->where('id', $request->id)->first();
        if ($video && $video->tipe == 'file') {
            $this->deleteFile($video->url);
        }

        DB::table('video_edukasi')
            ->where('id', $request->id)
            ->update([
                'deleted_at' => now(),
            ]);

        return redirect()->route('video_edukasi.index')->with('status', ['success', 'Data berhasil dihapus']);
    }

    /**
     * Tentukan nilai kolom url berdasarkan tipe.
     * - youtube: ambil dari input url
     * - file: upload file baru, atau pertahankan file lama jika tidak diganti
     */
    private function resolveUrl(Request $request, $existing = null)
    {
        if ($request->tipe == 'file') {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $name = Str::uuid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('videos/edukasi'), $name);
                return 'videos/edukasi/' . $name;
            }
            // Tidak upload file baru saat edit -> pertahankan yang lama
            return $existing->url ?? '';
        }

        return $request->url;
    }

    private function deleteFile($path)
    {
        $full = public_path($path);
        if ($path && File::exists($full)) {
            File::delete($full);
        }
    }
}
