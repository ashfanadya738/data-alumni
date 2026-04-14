<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengguna;
use App\Models\PermohonanSekolah;
use App\Models\Provinsi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Notifications\PermohonanSekolahBaru;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function create()
    {
        $provinsi = Provinsi::all();
        return view('auth.register', compact('provinsi'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_sekolah'  => 'required|string|max:150',
            'provinsiID'    => 'required|integer|exists:provinsi,provinsiID',
            'kabupatenID'   => 'required|integer|exists:kabupaten,kabupatenID',
            'kecamatanID'   => 'nullable|integer|exists:kecamatan,kecamatanID',
            'desaID'        => 'nullable|string|exists:desa,desaID|max:20',
            'email_kontak'  => 'required|email|max:255|unique:permohonan_sekolah,email_kontak',
            'no_kontak'     => 'required|string|max:20|unique:permohonan_sekolah,no_kontak',
            'name'          => 'required|string|max:255|unique:pengguna,nama_pengguna',
            'email'         => 'required|email|unique:pengguna,email|max:255',
            'password'      => 'required|min:6|confirmed',
        ]);

        DB::beginTransaction();

        try {
            $kodePermohonan = 'PMB-' . date('Ymd') . '-' . strtoupper(Str::random(5));

            $user = Pengguna::create([
                'nama_pengguna'     => $request->name,
                'email'             => $request->email,
                'kata_sandi'        => $request->password,
                'jenis_pengguna'    => 'admin_sekolah_luar',
                'verification_code' => null,
                'email_verified_at' => now(),
            ]);

            $permohonan = PermohonanSekolah::create([
                'kode_permohonan'    => $kodePermohonan,
                'tanggal_permohonan' => now()->toDateString(),
                'nama_sekolah'       => $request->nama_sekolah,
                'jenjang_sekolah'    => 'SMP',
                'provinsiID'         => $request->provinsiID,
                'kabupatenID'        => $request->kabupatenID,
                'kecamatanID'        => $request->kecamatanID,
                'desaID'             => $request->desaID,
                'email_kontak'       => $request->email_kontak,
                'no_kontak'          => $request->no_kontak,
                'status_permohonan'  => 'pending',
                'catatan_admin'      => null,
                'created_by'         => $user->id_pengguna,
                'updated_by'         => null,
            ]);

            $superadmins = Pengguna::where('jenis_pengguna', 'superadmin')->get();

            if ($superadmins->count() > 0) {
                foreach ($superadmins as $superadmin) {
                    try {
                        $superadmin->notify(new PermohonanSekolahBaru($permohonan));
                        Log::info('Notifikasi terkirim ke: ' . $superadmin->email);
                    } catch (\Exception $e) {
                        Log::error('Gagal kirim notifikasi: ' . $e->getMessage());
                    }
                }
            } else {
                Log::warning('Tidak ada superadmin ditemukan');
            }

            DB::commit();

            // Redirect ke halaman register dulu biar notifikasi muncul
            return redirect()->route('register.sekolah')
                ->with('success', 'Pendaftaran berhasil! Silakan login dan tunggu persetujuan admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Register gagal: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}