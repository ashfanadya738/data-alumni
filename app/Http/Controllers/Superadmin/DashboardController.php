<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengguna;  
use App\Models\Sekolah;
use App\Models\OrangTua;
use App\Models\Alumni;
use App\Models\PermohonanSekolah;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ==============================
        // Statistik Utama
        // ==============================
        $totalPengguna   = Pengguna::count();
        $totalSekolah    = Sekolah::count();
        $totalOrangTua   = OrangTua::count();
        $totalAlumni     = Alumni::count();

        // ==============================
        // Status Permohonan
        // ==============================
        $totalPermohonan = PermohonanSekolah::count();

        $permohonanStatus = [
            'pending'   => PermohonanSekolah::where('status_permohonan', 'pending')->count(),
            'disetujui' => PermohonanSekolah::where('status_permohonan', 'disetujui')->count(),
            'ditolak'   => PermohonanSekolah::where('status_permohonan', 'ditolak')->count(),
        ];

        $penggunaByRole = [
            'superadmin'         => Pengguna::where('jenis_pengguna', 'superadmin')->count(),
            'admin_smp'          => Pengguna::where('jenis_pengguna', 'admin_smp')->count(),
            'guru_smp'           => Pengguna::where('jenis_pengguna', 'guru_smp')->count(),
            'admin_sekolah_luar' => Pengguna::where('jenis_pengguna', 'admin_sekolah_luar')->count(),
        ];

        // ==============================
        // Alumni per Bulan (12 bln terakhir)
        // ==============================
        $alumniPerBulan = [];
        $labelBulan     = [];
        for ($i = 11; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $key   = $bulan->format('Y-m');
            $label = $bulan->translatedFormat('M Y');
            $alumniPerBulan[$key]  = Alumni::whereYear('created_at', $bulan->year)
                                           ->whereMonth('created_at', $bulan->month)
                                           ->count();
            $labelBulan[$key] = $label;
        }

        // ==============================
        // Sekolah Daftar per Bulan (12 bln terakhir)
        // ==============================
        $sekolahPerBulan = [];
        for ($i = 11; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $key   = $bulan->format('Y-m');
            $sekolahPerBulan[$key] = Sekolah::whereYear('created_at', $bulan->year)
                                            ->whereMonth('created_at', $bulan->month)
                                            ->count();
        }

        // ==============================
        // Top 5 Sekolah Alumni Terbanyak
        // (alumni -> created_by -> pengguna -> id_sekolah -> sekolah)
        // ==============================
        $topSekolah = DB::table('alumni')
            ->join('pengguna', 'alumni.created_by', '=', 'pengguna.id_pengguna')
            ->join('sekolah', 'pengguna.id_sekolah', '=', 'sekolah.id_sekolah')
            ->select('sekolah.nama_sekolah', DB::raw('COUNT(alumni.id_alumni) as total'))
            ->groupBy('sekolah.id_sekolah', 'sekolah.nama_sekolah')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // ==============================
        // Notifikasi
        // ==============================
        $notifications = $user->notifications()->latest()->take(10)->get();
        $unreadCount   = $user->unreadNotifications()->count();

        // ==============================
        // Aktivitas Hari Ini
        // ==============================
        $today = Carbon::today();
        $aktivitasHariIni = [
            'pengguna_baru'    => Pengguna::whereDate('created_at', $today)->count(),
            'permohonan_baru'  => PermohonanSekolah::whereDate('created_at', $today)->count(),
            'alumni_baru'      => Alumni::whereDate('created_at', $today)->count(),
        ];

        return view('superadmin.dashboard', compact(
            'totalPengguna',
            'totalSekolah',
            'totalOrangTua',
            'totalAlumni',
            'totalPermohonan',
            'permohonanStatus',
            'penggunaByRole',
            'labelBulan',
            'alumniPerBulan',
            'sekolahPerBulan',
            'topSekolah',
            'notifications',
            'unreadCount',
            'aktivitasHariIni'
        ));
    }

    public function markNotificationRead($id)
    {
        $notification = auth()->user()->notifications()->find($id);
        if ($notification) $notification->markAsRead();
        return response()->json(['success' => true]);
    }

    public function markAllNotificationsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return redirect()->back()->with('success', 'Semua notifikasi telah dibaca');
    }
}