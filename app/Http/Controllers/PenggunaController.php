<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenggunaController extends Controller
{
   public function index(Request $request)
{
    $pengguna = Pengguna::with('sekolah')
                ->orderBy('id_sekolah')
                ->orderBy('jenis_pengguna')
                ->get();

    $sekolahList = Sekolah::orderBy('nama_sekolah')->get();

    return view('pengguna.index', compact('pengguna', 'sekolahList'));
}

    public function create()
    {
        $sekolahList = Sekolah::orderBy('nama_sekolah')->get();
        return view('pengguna.create', compact('sekolahList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pengguna'  => 'required|string|max:150',
            'email'          => 'required|email|unique:pengguna,email',
            'kata_sandi'     => 'required|min:6',
            'id_sekolah'     => 'nullable|exists:sekolah,id_sekolah', // Ubah jadi nullable
            'jenis_pengguna' => 'required|in:superadmin,admin_smp,guru_smp,admin_sekolah_luar',
        ]);

        // Validasi tambahan: admin_smp dan guru_smp harus memiliki sekolah
        if (in_array($request->jenis_pengguna, ['admin_smp', 'guru_smp']) && !$request->id_sekolah) {
            return back()->withErrors(['id_sekolah' => 'Sekolah harus dipilih untuk Admin SMP dan Guru'])->withInput();
        }

        Pengguna::create([
            'nama_pengguna'  => $request->nama_pengguna,
            'email'          => $request->email,
            'kata_sandi'     => bcrypt($request->kata_sandi), // Langsung bcrypt
            'id_sekolah'     => $request->id_sekolah,
            'jenis_pengguna' => $request->jenis_pengguna,
            'created_by'     => Auth::id(),
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        $sekolahList = Sekolah::orderBy('nama_sekolah')->get();

        return view('pengguna.edit', compact('pengguna', 'sekolahList'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pengguna'  => 'required|string|max:150',
            'email'          => 'required|email|unique:pengguna,email,' . $id . ',id_pengguna',
            'id_sekolah'     => 'nullable|exists:sekolah,id_sekolah', // Ubah jadi nullable
            'jenis_pengguna' => 'required|in:superadmin,admin_smp,guru_smp,admin_sekolah_luar',
        ]);

        // Validasi tambahan: admin_smp dan guru_smp harus memiliki sekolah
        if (in_array($request->jenis_pengguna, ['admin_smp', 'guru_smp']) && !$request->id_sekolah) {
            return back()->withErrors(['id_sekolah' => 'Sekolah harus dipilih untuk Admin SMP dan Guru'])->withInput();
        }

        $pengguna = Pengguna::findOrFail($id);

        $data = [
            'nama_pengguna'  => $request->nama_pengguna,
            'email'          => $request->email,
            'id_sekolah'     => $request->id_sekolah,
            'jenis_pengguna' => $request->jenis_pengguna,
            'updated_by'     => Auth::id(),
        ];

        if ($request->filled('kata_sandi')) {
            $data['kata_sandi'] = bcrypt($request->kata_sandi);
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')
            ->with('success', 'Pengguna berhasil diupdate');
    }

    public function destroy($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        
        // Cek apakah pengguna memiliki relasi sebelum dihapus
        // Tambahkan logic jika diperlukan
        
        $pengguna->delete();

        return redirect()->route('pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus');
    }
}