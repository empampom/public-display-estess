<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DisplayBedController;
use App\Http\Controllers\KonfigurasiController;
use App\Http\Controllers\AntrianUrutanController;
use App\Http\Controllers\AntrianFarmasiController;
use App\Http\Controllers\AntrianPoliklinikController;
use App\Http\Controllers\AntrianRadiologiController;
use App\Http\Controllers\VideoEdukasiController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    $list_antrian = DB::table('antrian')
        ->select('id', 'nama')
        ->whereNull('deleted_at')
        ->orderBy('nama')
        ->get();
    $list_antrian_dokter = DB::table('antrian_dokter')
        ->select('id', 'nama')
        ->whereNull('deleted_at')
        ->orderBy('nama')
        ->get();
    return view('homepage', compact('list_antrian','list_antrian_dokter'));
})->name('home');
Route::controller(AjaxController::class)->group(function () {
    Route::post('/cari_pasien', 'CariPasien')->name('cari_pasien');
});

// Login Konfigurasi
Route::get('/login-konfigurasi', [LoginController::class, 'showLoginForm'])->name('login.konfigurasi');
Route::post('/login-konfigurasi', [LoginController::class, 'login'])->name('login.konfigurasi');
Route::post('/logout-konfigurasi', [LoginController::class, 'logout'])->name('logout.konfigurasi');

Route::prefix('konfigurasi')->group(function () {
    Route::controller(KonfigurasiController::class)->group(function () {
        Route::get('/', 'index')->name('konfigurasi.index');
        Route::post('/form', 'form')->name('konfigurasi.form');
        Route::post('/store', 'store')->name('konfigurasi.store');
        Route::post('/update', 'update')->name('konfigurasi.update');
        Route::post('/destroy', 'destroy')->name('konfigurasi.destroy');
        
        Route::post('/form-dokter', 'formDokter')->name('konfigurasi.formDokter');
        Route::post('/store-dokter', 'storeDokter')->name('konfigurasi.storeDokter');
        Route::post('/update-dokter', 'updateDokter')->name('konfigurasi.updateDokter');
        Route::post('/destroy-dokter', 'destroyDokter')->name('konfigurasi.destroyDokter');

        Route::get('/detail/{antrian_id}', 'detail')->name('konfigurasi.detail');
        Route::post('/form_detail', 'formDetail')->name('konfigurasi.form_detail');
        Route::post('/store_detail', 'storeDetail')->name('konfigurasi.store_detail');
        Route::post('/update_detail', 'updateDetail')->name('konfigurasi.update_detail');
        Route::post('/destroy_detail', 'destroyDetail')->name('konfigurasi.destroy_detail');
        Route::get('/loket/{antrian_id}', 'loket')->name('konfigurasi.loket');
        Route::post('/form_loket', 'formLoket')->name('konfigurasi.form_loket');
        Route::post('/store_loket', 'storeLoket')->name('konfigurasi.store_loket');
        Route::post('/update_loket', 'updateLoket')->name('konfigurasi.update_loket');
        Route::post('/destroy_loket', 'destroyLoket')->name('konfigurasi.destroy_loket');
    });
});
Route::prefix('antrian_urutan')->group(function () {
    Route::controller(AntrianUrutanController::class)->group(function () {
        Route::get('/penomoran/{antrian_id}', 'penomoran')->name('antrian_urutan.penomoran');
        Route::get('/penomoran_add/{antrian_id}/{antrian_detail_id}', 'penomoranAdd')->name('antrian_urutan.penomoran_add');
        Route::get('/perjanjian_print/{nama_pasien}/{no_mr}/{nama_bagian}/{jenis_periksa_lab}/{tgl_order}/{tgl_kontrol}', 'perjanjianPrint')->name('antrian_urutan.perjanjian_print');
        Route::get('/perjanjian_print', 'perjanjianPrint')->name('antrian_urutan.perjanjian_print');
        Route::get('/perjanjian_print_radiologi', 'perjanjianPrintRadiologi')->name('antrian_urutan.perjanjian_print_radiologi');
        Route::post('/penomoran_add', 'penomoranAddDetail')->name('antrian_urutan.penomoran_add_detail');
        Route::get('/penomoran_add/{registrasi_id}', 'penomoranAddDetailResep')->name('antrian_urutan.penomoran_add_detail_resep');
        Route::get('/cek_nomor/{registrasi_id}', 'cekNomor')->name('antrian_urutan.cek_nomor');
        Route::get('/pemanggilan/{antrian_id}', 'pemanggilan')->name('antrian_urutan.pemanggilan');
        Route::get('/pemanggilan/cetak/{antrian_urutan_id}', 'pemanggilanCetak')->name('antrian_urutan.pemanggilan_cetak');
        Route::get('/pemanggilan_loket/{antrian_id}/{id}', 'pemanggilanLoket')->name('antrian_urutan.pemanggilan_loket');
        Route::get('/pemanggilan_refresh/{antrian_id}', 'pemanggilanRefresh')->name('antrian_urutan.pemanggilan_refresh');
        Route::get('/perjanjian_refresh', 'perjanjianRefresh')->name('antrian_urutan.perjanjian_refresh');
        Route::get('/perjanjian_radiologi_refresh', 'perjanjianRadiologiRefresh')->name('antrian_urutan.perjanjian_radiologi_refresh');
        Route::get('/pemanggilan_lagi/{antrian_id}/{id}', 'pemanggilanLagi')->name('antrian_urutan.pemanggilan_lagi');
        Route::get('/pemanggilan_ulang/{antrian_id}/{id}', 'pemanggilanUlang')->name('antrian_urutan.pemanggilan_ulang');
        Route::get('/tampilan/{antrian_id}', 'tampilan')->name('antrian_urutan.tampilan');
        Route::get('/perjanjian/{antrian_id}', 'perjanjian')->name('antrian_urutan.perjanjian');
        Route::get('/perjanjian_radiologi', 'perjanjian_radiologi')->name('antrian_urutan.perjanjian_radiologi');
        Route::get('/tampilan_check/{antrian_id}', 'tampilanCheck')->name('antrian_urutan.tampilan_check');
        Route::get('/antrian_terakhir/{antrian_id}', 'antrianTerakhir')->name('antrian_urutan.antrian_terakhir');
        Route::post('/tampilan_update', 'tampilanUpdate')->name('antrian_urutan.tampilan_update');
    });
});
Route::prefix('antrian_farmasi')->controller(AntrianFarmasiController::class)->group(function () {
    Route::get('/tampilan', 'tampilan')->name('antrian_farmasi.tampilan');
    Route::get('/tampilan_check', 'tampilanCheck')->name('antrian_farmasi.tampilan_check');
    Route::post('/tampilan_update', 'tampilanUpdate')->name('antrian_farmasi.tampilan_update');
});
Route::prefix('antrian_poliklinik')->group(function () {
    Route::controller(AntrianPoliklinikController::class)->group(function () {
        Route::get('/tampilan/{id}', 'tampilan')->name('antrian_poliklinik.tampilan');
        Route::get('/tampilan_check/{id}', 'tampilanCheck')->name('antrian_poliklinik.tampilan_check');
        Route::get('/tampilan_list_panggil/{id}', 'tampilanListPanggil')->name('antrian_poliklinik.tampilan_list_panggil');
        Route::get('/tampilan_list_pasien/{id}', 'tampilanListPasien')->name('antrian_poliklinik.tampilan_list_pasien');
        Route::get('/tampilan_update/{id}', 'tampilanUpdate')->name('antrian_poliklinik.tampilan_update');
    });
});
Route::prefix('antrian_radiologi')->group(function () {
    Route::controller(AntrianRadiologiController::class)->group(function () {
        Route::get('/tampilan', 'tampilan')->name('antrian_radiologi.tampilan');
        Route::get('/tampilan_check', 'tampilanCheck')->name('antrian_radiologi.tampilan_check');
        Route::get('/tampilan_list_panggil', 'tampilanListPanggil')->name('antrian_radiologi.tampilan_list_panggil');
        Route::get('/tampilan_list_pasien', 'tampilanListPasien')->name('antrian_radiologi.tampilan_list_pasien');
        Route::get('/tampilan_update', 'tampilanUpdate')->name('antrian_radiologi.tampilan_update');
    });
});
Route::prefix('display_bed')->group(function () {
    Route::controller(DisplayBedController::class)->group(function () {
        Route::get('/tampilan', 'tampilan')->name('display_bed.tampilan');
        Route::get('/tampilan_refresh', 'tampilanRefresh')->name('display_bed.tampilan_refresh');
        Route::get('/visualisasi', 'visualisasi')->name('display_bed.visualisasi');
        Route::get('/visualisasi_get_room', 'visualisasiGetRoom')->name('display_bed.visualisasi_get_room');
        Route::get('/visualisasi_get_bed/{bagian_id}/{jumlah_bed}/{no_kamar}', 'visualisasiGetBed')->name('display_bed.visualisasi_get_bed');
        Route::get('/visualisasi_display', 'visualisasiDisplay')->name('display_bed.visualisasi_display');
    });
});
Route::prefix('laporan')->group(function () {
    Route::controller(LaporanController::class)->group(function () {
        Route::get('/laporan_form/{antrian_id}', 'laporanForm')->name('antrian_urutan.laporan_form');
        Route::post('/laporan_hasil', 'laporanHasil')->name('antrian_urutan.laporan_hasil');
        // Route::get('/export/{antrian_id}', 'export')->name('antrian_urutan.export');
    });
});

Route::prefix('video_edukasi')->group(function () {
    Route::controller(VideoEdukasiController::class)->group(function () {
        Route::get('/', 'index')->name('video_edukasi.index');
        Route::post('/form', 'form')->name('video_edukasi.form');
        Route::post('/store', 'store')->name('video_edukasi.store');
        Route::post('/update', 'update')->name('video_edukasi.update');
        Route::post('/destroy', 'destroy')->name('video_edukasi.destroy');
    });
});

Route::prefix('isi_data')->group(function () {
    Route::controller(DataController::class)->group(function () {
        Route::get('/form', 'form')->name('data.form');
        Route::post('/action', 'action')->name('data.action');
    });
});
