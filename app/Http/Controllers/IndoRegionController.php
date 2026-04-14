<?php
// app/Http/Controllers/IndoRegionController.php

namespace App\Http\Controllers;

use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Desa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class IndoRegionController extends Controller
{
    public function getKabupaten(Request $request)
    {
        try {
            $request->validate([
                'provinsiID' => 'required|integer'
            ]);

            Log::info('Fetching kabupaten for provinsiID: ' . $request->provinsiID);

            $kabupaten = Kabupaten::where('provinsiID', $request->provinsiID)
                ->orderBy('nama_kabupaten')
                ->get(['kabupatenID', 'nama_kabupaten']);
            
            return response()->json($kabupaten);
            
        } catch (\Exception $e) {
            Log::error('Error in getKabupaten: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan'], 500);
        }
    }

    public function getKecamatan(Request $request)
    {
        try {
            $request->validate([
                'kabupatenID' => 'required|integer'
            ]);

            Log::info('Fetching kecamatan for kabupatenID: ' . $request->kabupatenID);

            $kecamatan = Kecamatan::where('kabupatenID', $request->kabupatenID)
                ->orderBy('nama_kecamatan')
                ->get(['kecamatanID', 'nama_kecamatan']);
            
            return response()->json($kecamatan);
            
        } catch (\Exception $e) {
            Log::error('Error in getKecamatan: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan'], 500);
        }
    }

    public function getDesa(Request $request)
    {
        try {
            $request->validate([
                'kecamatanID' => 'required|integer'
            ]);

            Log::info('Fetching desa for kecamatanID: ' . $request->kecamatanID);

            $desa = Desa::where('kecamatanID', $request->kecamatanID)
                ->orderBy('nama_desa')
                ->get(['desaID', 'nama_desa']);
            
            return response()->json($desa);
            
        } catch (\Exception $e) {
            Log::error('Error in getDesa: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan'], 500);
        }
    }
}