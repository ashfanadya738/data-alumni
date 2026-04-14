<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\IndoRegionController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AlumniImportController;
use App\Http\Controllers\AlumniPortalController;
use App\Http\Controllers\PermohonanSekolahController;
use App\Http\Controllers\Superadmin\DashboardController;
use App\Http\Controllers\Superadmin\LisensiController as SuperadminLisensiController;
use App\Http\Controllers\Lisensi\PerpanjangController;
use App\Http\Controllers\AiLanggananController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LisensiController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| PUBLIC & AUTH LANDING
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('auth.Landing');
})->name('home');

Route::get('/home', fn() => view('landing'))->name('landing');

// Register & Permohonan (Public)
Route::get('/permohonan-sekolah/daftar',  [PermohonanSekolahController::class, 'create'])->name('permohonan-sekolah.public.create');
Route::post('/permohonan-sekolah/daftar', [PermohonanSekolahController::class, 'store'])->name('permohonan-sekolah.public.store');
Route::get('/register-sekolah',  [RegisterController::class, 'create'])->name('register.sekolah');
Route::post('/register-sekolah', [RegisterController::class, 'register'])->name('register.sekolah.store');

// ── TAMBAHAN: Route public untuk pendaftaran + langganan (no auth, karena user belum login) ──
Route::post('/permohonan-sekolah/daftar/snap-token', [PermohonanSekolahController::class, 'getSnapTokenPublic'])->name('permohonan-sekolah.public.snap_token');
Route::get('/permohonan-sekolah/sukses',             [PermohonanSekolahController::class, 'sukses'])->name('permohonan-sekolah.public.sukses');

// Webhook Midtrans — harus public & exclude dari CSRF (tambahkan di VerifyCsrfToken.php)
Route::post('/midtrans/webhook/daftar', [PermohonanSekolahController::class, 'midtransWebhook'])->name('permohonan-sekolah.midtrans.webhook');
// ─────────────────────────────────────────────────────────────────────────────────────────────

// Wilayah (Public)
Route::get('/indoregion/kabupaten', [IndoRegionController::class, 'getKabupaten'])->name('indoregion.kabupaten');
Route::get('/indoregion/kecamatan', [IndoRegionController::class, 'getKecamatan'])->name('indoregion.kecamatan');
Route::get('/indoregion/desa',      [IndoRegionController::class, 'getDesa'])->name('indoregion.desa');

/*
|--------------------------------------------------------------------------
| AREA AUTHENTICATED
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /**
     * MIDTRANS & AI LANGGANAN
     * Taruh di luar 'cek.lisensi' supaya user yang lisensinya mati tetap bisa bayar.
     */
    Route::prefix('ai-langganan')->name('ai_langganan.')->group(function() {
        Route::post('/snap-token', [AiLanggananController::class, 'getSnapToken'])->name('snap_token');
        Route::post('/store',      [AiLanggananController::class, 'store'])->name('store');
        Route::get('/finish',      [AiLanggananController::class, 'finish'])->name('finish');
    });

    // Lisensi Basic
    Route::get('/lisensi/aktivasi',  [LisensiController::class, 'aktivasiForm'])->name('lisensi.aktivasi');
    Route::post('/lisensi/aktivasi', [LisensiController::class, 'aktivasiProses'])->name('lisensi.aktivasi.proses');
    Route::get('/lisensi/expired',   [LisensiController::class, 'expired'])->name('lisensi.expired');
    Route::get('/lisensi/info',      [LisensiController::class, 'info'])->name('lisensi.info');

    // Superadmin Management
    Route::prefix('superadmin')->group(function() {
        Route::prefix('lisensi')->name('superadmin.lisensi.')->group(function () {
            Route::get('/',                      [SuperadminLisensiController::class, 'index'])->name('index');
            Route::post('/store',                [SuperadminLisensiController::class, 'store'])->name('store');
            Route::get('/request',               [SuperadminLisensiController::class, 'requestIndex'])->name('request.index');
            Route::get('/request/{id}',          [SuperadminLisensiController::class, 'requestDetail'])->name('request.detail');
            Route::post('/request/{id}/setujui', [SuperadminLisensiController::class, 'requestSetujui'])->name('request.setujui');
            Route::post('/request/{id}/tolak',   [SuperadminLisensiController::class, 'requestTolak'])->name('request.tolak');
            Route::post('/request/{id}/lunas',   [SuperadminLisensiController::class, 'requestKonfirmasiLunas'])->name('request.lunas');
            Route::post('/request/{id}/tolak-bukti', [SuperadminLisensiController::class, 'requestTolakBukti'])->name('request.tolak-bukti');
            Route::get('/{id}',                  [SuperadminLisensiController::class, 'detail'])->name('detail');
            Route::post('/{id}/perpanjang',      [SuperadminLisensiController::class, 'perpanjang'])->name('perpanjang');
            Route::post('/{id}/nonaktifkan',     [SuperadminLisensiController::class, 'nonaktifkan'])->name('nonaktifkan');
        });

        Route::get('/ai-langganan',              [AiLanggananController::class, 'index'])->name('superadmin.ai_langganan.index');
        Route::post('/ai-langganan/{id}/acc',    [AiLanggananController::class, 'acc'])->name('ai_langganan.acc');
        Route::post('/ai-langganan/{id}/reject', [AiLanggananController::class, 'reject'])->name('ai_langganan.reject');
    });

    /*
    |--------------------------------------------------------------------------
    | WITH LICENSE CHECK (Gated Routes)
    |--------------------------------------------------------------------------
    */
    Route::middleware('cek.lisensi')->group(function () {

          Route::get('/alumni/dashboard', [AlumniController::class, 'dashboard'])->name('alumni.dashboard');
// ✅ Harusnya (nama jadi 'alumni.profile.update')
Route::put('/alumni/profile/update', [AlumniController::class, 'updateProfile'])->name('alumni.profile.update');
Route::get('/alumni/profile/edit',   [AlumniController::class, 'editProfile'])->name('alumni.profile.edit');

Route::get('/alumni/export-excel', [AlumniController::class, 'exportExcel'])->name('alumni.export.excel');
Route::get('/alumni/{id}/kartu', [AlumniController::class, 'cetakKartu'])->name('alumni.kartu');

Route::get('/sekolah/{id}/alumni', [SekolahController::class, 'getAlumni'])->name('sekolah.alumni');


Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user->jenis_pengguna === 'superadmin') return redirect()->route('superadmin.dashboard');
    if ($user->jenis_pengguna === 'alumni') return redirect()->route('alumni.dashboard');

    $idPengguna = $user->id_pengguna;

    // Lisensi sekolah
    $lisensi = \App\Models\LisensiSekolah::where('id_pengguna', $idPengguna)
                ->latest()->first();

    // AI Langganan
    $aiLangganan = \App\Models\AiLangganan::where('id_pengguna', $idPengguna)
                    ->latest()->first();

    // Stats — filter by created_by (pengguna yang input)
    $totalAlumni    = \App\Models\Alumni::where('created_by', $idPengguna)->count();
    $totalOrangTua  = \App\Models\OrangTua::where('created_by', $idPengguna)->count();
    $totalAngkatan  = \App\Models\Alumni::where('created_by', $idPengguna)->distinct('angkatan')->count('angkatan');
    $sekolah        = \App\Models\Sekolah::where('id_sekolah', $user->id_sekolah)->first();

    $alumniTerbaru     = \App\Models\Alumni::where('created_by', $idPengguna)->latest()->take(5)->get();
    $alumniBaruHariIni = \App\Models\Alumni::where('created_by', $idPengguna)->whereDate('created_at', today())->count();
    $totalLakiLaki     = \App\Models\Alumni::where('created_by', $idPengguna)->where('jenis_kelamin', 'Laki-laki')->count();
    $totalPerempuan    = \App\Models\Alumni::where('created_by', $idPengguna)->where('jenis_kelamin', 'Perempuan')->count();

    $alumniPerBulan = [];
    for ($i = 1; $i <= 12; $i++) {
        $alumniPerBulan[] = \App\Models\Alumni::where('created_by', $idPengguna)
                                ->whereYear('created_at', date('Y'))
                                ->whereMonth('created_at', $i)
                                ->count();
    }

    return view('dashboard', compact(
        'user', 'lisensi', 'aiLangganan',
        'totalAlumni', 'totalOrangTua', 'totalAngkatan',
        'sekolah', 'alumniTerbaru', 'alumniBaruHariIni',
        'totalLakiLaki', 'totalPerempuan', 'alumniPerBulan'
    ));
})->name('dashboard');

        Route::get('/superadmin/dashboard', [DashboardController::class, 'index'])->name('superadmin.dashboard');

        // Resources & Actions
        Route::post('/lisensi/request/upload-bukti/{id}', [PerpanjangController::class, 'uploadBukti'])->name('lisensi.upload.bukti');
        Route::get('/lisensi/perpanjang',                 [PerpanjangController::class, 'form'])->name('lisensi.perpanjang');
        Route::post('/lisensi/perpanjang/kirim',          [PerpanjangController::class, 'kirimRequest'])->name('lisensi.perpanjang.kirim');

        Route::post('/permohonan-sekolah/{id}/approve', [PermohonanSekolahController::class, 'approve'])->name('permohonan-sekolah.approve');
        Route::post('/permohonan-sekolah/{id}/reject',  [PermohonanSekolahController::class, 'reject'])->name('permohonan-sekolah.reject');

       Route::get('/alumni/cetak-pdf',  [AlumniController::class, 'cetakPdf'])->name('alumni.cetak-pdf');
Route::get('/alumni/import',          [AlumniImportController::class, 'index'])->name('alumni.import.form');
Route::post('/alumni/import',         [AlumniImportController::class, 'import'])->name('alumni.import.proses');
Route::get('/alumni/import/template', [AlumniImportController::class, 'downloadTemplate'])->name('alumni.import.template');

        Route::resources([
            'sekolah'            => SekolahController::class,
            'pengguna'           => PenggunaController::class,
            'orang_tua'          => OrangTuaController::class,
            'alumni'             => AlumniController::class,
            'permohonan-sekolah' => PermohonanSekolahController::class,
        ]);

        // API Wilayah (Logged In)
        Route::get('api/kabupaten/{provinsiID}',  [PermohonanSekolahController::class, 'getKabupaten'])->name('api.kabupaten');
        Route::get('api/kecamatan/{kabupatenID}', [PermohonanSekolahController::class, 'getKecamatan'])->name('api.kecamatan');
        Route::get('api/desa/{kecamatanID}',      [PermohonanSekolahController::class, 'getDesa'])->name('api.desa');
    });

});

Route::post('/midtrans/webhook/test', function (Request $request) {
    Log::info('[TEST WEBHOOK] Data simulasi:', $request->all());
    return response('OK', 200);
})->name('midtrans.webhook.test');

require __DIR__.'/auth.php';
