<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\AlumniImport;
use App\Exports\AlumniTemplateExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Alumni;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AlumniImportController extends Controller
{
    public function index()
    {
        return view('alumni.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ], [
            'file.required' => 'File harus dipilih',
            'file.mimes' => 'File harus berformat Excel (xlsx, xls, csv)',
            'file.max' => 'Ukuran file maksimal 2MB'
        ]);

        DB::beginTransaction();
        
        try {
            $import = new AlumniImport();
            Excel::import($import, $request->file('file'));
            
            $importedCount = $import->getImportedCount();
            $skippedCount = $import->getSkippedCount();
            
            DB::commit();

            $message = "Import selesai! ";
            if ($importedCount > 0) {
                $message .= "Berhasil import {$importedCount} data alumni. ";
            }
            if ($skippedCount > 0) {
                $message .= "{$skippedCount} data dilewati (NISN sudah terdaftar). ";
            }
            
            if ($importedCount == 0 && $skippedCount == 0) {
                return redirect()->back()
                    ->with('error', 'Tidak ada data yang berhasil diimport. Periksa format file Anda.');
            } elseif ($importedCount == 0 && $skippedCount > 0) {
                return redirect()->back()
                    ->with('warning', $message . 'Semua data sudah terdaftar sebelumnya.');
            } else {
                return redirect()->route('alumni.index')
                    ->with('success', $message);
            }
            
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            DB::rollBack();
            
            $errors = [];
            foreach ($e->failures() as $failure) {
                $errors[] = "Baris {$failure->row()}: " . implode(', ', $failure->errors());
            }
            
            return redirect()->back()
                ->with('error', 'Validasi gagal:<br>' . implode('<br>', $errors));
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Import alumni error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return redirect()->back()
                ->with('error', 'Gagal import data: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new AlumniTemplateExport(), 'template_import_alumni.xlsx');
    }
}