<?php

namespace App\Http\Controllers;

use App\Models\OrangTua;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrangTuaController extends Controller
{
    public function index()
    {
        $orangTua = OrangTua::latest()->paginate(10);

        return view('orang_tua.index', [
            'orangTua' => $orangTua
        ]);
    }

    public function create()
    {
        return view('orang_tua.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ayah'     => 'nullable|string|max:100',
            'pekerjaan_ayah'=> 'nullable|string|max:100',
            'no_hp_ayah'    => 'nullable|string|max:20',

            'nama_ibu'      => 'nullable|string|max:100',
            'pekerjaan_ibu'=> 'nullable|string|max:100',
            'no_hp_ibu'     => 'nullable|string|max:20',

            'nama_wali'     => 'nullable|string|max:100',
            'hubungan_wali'=> 'nullable|string|max:50',
            'no_hp_wali'    => 'nullable|string|max:20',

            'alamat'        => 'nullable|string',
        ]);

        $data = $request->all();
        $data['created_by'] = Auth::id();

        OrangTua::create($data);

        return redirect()->route('orang_tua.index')
            ->with('success', 'Data orang tua berhasil disimpan!');
    }

    public function show($id)
    {
        $orangTua = OrangTua::findOrFail($id);

        return view('orang_tua.show', compact('orangTua'));
    }

    public function edit($id)
    {
        $orangTua = OrangTua::findOrFail($id);

        return view('orang_tua.edit', compact('orangTua'));
    }

    public function update(Request $request, $id)
    {
        $orangTua = OrangTua::findOrFail($id);

        $request->validate([
            'nama_ayah'     => 'nullable|string|max:100',
            'pekerjaan_ayah'=> 'nullable|string|max:100',
            'no_hp_ayah'    => 'nullable|string|max:20',

            'nama_ibu'      => 'nullable|string|max:100',
            'pekerjaan_ibu'=> 'nullable|string|max:100',
            'no_hp_ibu'     => 'nullable|string|max:20',

            'nama_wali'     => 'nullable|string|max:100',
            'hubungan_wali'=> 'nullable|string|max:50',
            'no_hp_wali'    => 'nullable|string|max:20',

            'alamat'        => 'nullable|string',
        ]);

        $data = $request->all();
        $data['updated_by'] = Auth::id();

        $orangTua->update($data);

        return redirect()->route('orang_tua.index')
            ->with('success', 'Data orang tua berhasil diupdate!');
    }

    public function destroy($id)
    {
        $orangTua = OrangTua::findOrFail($id);
        $orangTua->delete();

        return redirect()->route('orang_tua.index')
            ->with('success', 'Data orang tua berhasil dihapus!');
    }
}
