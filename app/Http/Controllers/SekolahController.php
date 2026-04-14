<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Desa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SekolahController extends Controller
{
  public function index()
{
    $user = Auth::user();
    $isSuperAdmin = $user->jenis_pengguna === \App\Models\Pengguna::SUPERADMIN;

    $query = Sekolah::with(['provinsi', 'kabupaten', 'kecamatan', 'desa']);

    if ($isSuperAdmin) {
        // Superadmin lihat SEMUA sekolah — JANGAN ada where()
        $sekolah = $query->get();
    } else {
        // Non-superadmin — hanya sekolah miliknya
        if (!$user->id_sekolah) {
            $sekolah = collect(); // kosong kalau belum punya sekolah
        } else {
            $sekolah = $query->where('id_sekolah', $user->id_sekolah)->get();
        }
    }

    return view('sekolah.index', [
        'sekolah'       => $sekolah,
        'totalSekolah'  => $isSuperAdmin ? Sekolah::count() : $sekolah->count(),
        'negeriCount'   => $isSuperAdmin
                            ? Sekolah::where('status_sekolah', 'NEGERI')->count()
                            : $sekolah->where('status_sekolah', 'NEGERI')->count(),
        'swastaCount'   => $isSuperAdmin
                            ? Sekolah::where('status_sekolah', 'SWASTA')->count()
                            : $sekolah->where('status_sekolah', 'SWASTA')->count(),
        'provinsiCount' => Provinsi::count(),
        'provinsis'     => Provinsi::all(),
    ]);
}

    public function create()
    {
        return view('sekolah.create', [
            'provinsi' => Provinsi::all()
        ]);
    }

   public function store(Request $request)
{
    $request->validate([
        'npsn_sekolah'   => 'required|unique:sekolah,npsn_sekolah',
        'nama_sekolah'   => 'required|unique:sekolah,nama_sekolah',
        'status_sekolah' => 'required|in:NEGERI,SWASTA',
        'telepon_sekolah'=> 'nullable',
        'kepala_sekolah' => 'nullable|string|max:255',
        'akreditasi'     => 'nullable|in:A,B,C,TT',
        'tahun_berdiri'  => 'nullable|integer|min:1900|max:' . date('Y'),
        'alamat_sekolah' => 'nullable',
        'provinsiID'     => 'required|exists:provinsi,provinsiID',
        'kabupatenID'    => 'required|exists:kabupaten,kabupatenID',
        'kecamatanID'    => 'required|exists:kecamatan,kecamatanID',
        'desaID'         => 'required|exists:desa,desaID',
        'logo_sekolah'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->only([
        'npsn_sekolah',
        'nama_sekolah',
        'status_sekolah',
        'telepon_sekolah',
        'kepala_sekolah',
        'akreditasi',
        'tahun_berdiri',
        'alamat_sekolah',
        'provinsiID',
        'kabupatenID',
        'kecamatanID',
        'desaID',
    ]);

    $data['jenjang_sekolah'] = 'SMP';
    $data['created_by'] = Auth::id();

    if ($request->hasFile('logo_sekolah')) {
        $data['logo_sekolah'] = $request->file('logo_sekolah')
                                          ->store('logo_sekolah', 'public');
    }

    $sekolah = Sekolah::create($data);

    // Kalau bukan superadmin, hubungkan user ini ke sekolah yang baru dibuat
    if (Auth::user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN) {
        Auth::user()->update(['id_sekolah' => $sekolah->id_sekolah]);
    }

    return redirect()->route('sekolah.index')
        ->with('success', 'Data sekolah berhasil disimpan!');
}

    public function edit($id)
    {
        $sekolah = Sekolah::findOrFail($id);

        if (Auth::user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN && 
        Auth::user()->id_sekolah !== $sekolah->id_sekolah) {
        return redirect()->route('sekolah.index')->with('error', 'Anda tidak punya akses ke sekolah ini!');
    }

        return view('sekolah.edit', [
            'sekolah'   => $sekolah,
            'provinsi'  => Provinsi::all(),
            'kabupaten'=> Kabupaten::where('provinsiID', $sekolah->provinsiID)->get(),
            'kecamatan'=> Kecamatan::where('kabupatenID', $sekolah->kabupatenID)->get(),
            'desa'     => Desa::where('kecamatanID', $sekolah->kecamatanID)->get(),
        ]);
    }

public function show($id)
{
    $sekolah = Sekolah::with(['provinsi', 'kabupaten', 'kecamatan', 'desa'])
                ->findOrFail($id); // definisikan DULU

    // Baru cek akses
    if (Auth::user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN && 
        Auth::user()->id_sekolah !== $sekolah->id_sekolah) {
        return redirect()->route('sekolah.index')->with('error', 'Anda tidak punya akses ke sekolah ini!');
    }

    $relatedSchools = Sekolah::where('kecamatanID', $sekolah->kecamatanID)
                        ->where('id_sekolah', '!=', $sekolah->id_sekolah)
                        ->limit(5)->get();

    return view('sekolah.show', compact('sekolah', 'relatedSchools'));
}



    public function update(Request $request, $id)
    {
        $sekolah = Sekolah::findOrFail($id); // definisikan DULU

    if (Auth::user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN && 
        Auth::user()->id_sekolah !== $sekolah->id_sekolah) {
        return redirect()->route('sekolah.index')->with('error', 'Anda tidak punya akses ke sekolah ini!');
    }

        $sekolah = Sekolah::findOrFail($id);

       $request->validate([
            'npsn_sekolah'   => 'required|unique:sekolah,npsn_sekolah,' . $id . ',id_sekolah',
            'nama_sekolah'   => 'required|unique:sekolah,nama_sekolah,' . $id . ',id_sekolah',
            'status_sekolah' => 'required|in:NEGERI,SWASTA',
            'telepon_sekolah'=> 'nullable',
            'kepala_sekolah' => 'nullable|string|max:255',  // <-- TAMBAH
            'akreditasi'     => 'nullable|in:A,B,C,TT',     // <-- TAMBAH
            'tahun_berdiri'  => 'nullable|integer|min:1900|max:' . date('Y'), // <-- TAMBAH
            'alamat_sekolah' => 'required',
            'provinsiID'     => 'required|exists:provinsi,provinsiID',
            'kabupatenID'    => 'required|exists:kabupaten,kabupatenID',
            'kecamatanID'    => 'required|exists:kecamatan,kecamatanID',
            'desaID'         => 'required|exists:desa,desaID',
            'logo_sekolah'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'npsn_sekolah',
            'nama_sekolah',
            'status_sekolah',
            'telepon_sekolah',
            'kepala_sekolah',    // <-- TAMBAH
            'akreditasi',        // <-- TAMBAH
            'tahun_berdiri',     // <-- TAMBAH
            'alamat_sekolah',
            'provinsiID',
            'kabupatenID',
            'kecamatanID',
            'desaID',
        ]);

        // Jenjang tetap SMP
        $data['jenjang_sekolah'] = 'SMP';
        $data['updated_by'] = Auth::id();

        if ($request->hasFile('logo_sekolah')) {
            if ($sekolah->logo_sekolah) {
                Storage::disk('public')->delete($sekolah->logo_sekolah);
            }
            $data['logo_sekolah'] = $request->file('logo_sekolah')
                                              ->store('logo_sekolah', 'public');
        }

        $sekolah->update($data);

        return redirect()->route('sekolah.index')
            ->with('success', 'Data sekolah berhasil diupdate!');
    }

public function getAlumni($id)
{
    if (Auth::user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    $sekolah = Sekolah::findOrFail($id);

    // Ambil id_pengguna yang punya id_sekolah ini
    $penggunaIds = \App\Models\Pengguna::where('id_sekolah', $id)
                    ->pluck('id_pengguna');

    // Alumni yang created_by salah satu pengguna sekolah ini
    $alumni = \App\Models\Alumni::whereIn('created_by', $penggunaIds)
                ->orderBy('tahun_lulus', 'desc')
                ->orderBy('nama_lengkap')
                ->get(['id_alumni','nama_lengkap','email','nisn','angkatan','tahun_lulus','no_telp']);

    return response()->json([
        'sekolah' => $sekolah->nama_sekolah,
        'total'   => $alumni->count(),
        'alumni'  => $alumni,
    ]);
}

   public function destroy($id)
{
    $sekolah = Sekolah::findOrFail($id); // definisikan DULU

    if (Auth::user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN && 
        Auth::user()->id_sekolah !== $sekolah->id_sekolah) {
        return redirect()->route('sekolah.index')->with('error', 'Anda tidak punya akses ke sekolah ini!');
    }

    if ($sekolah->logo_sekolah) {
        Storage::disk('public')->delete($sekolah->logo_sekolah);
    }

    $sekolah->delete();

    return redirect()->route('sekolah.index')
        ->with('success', 'Data sekolah berhasil dihapus!');
}
}