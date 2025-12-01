<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Yayasan;
use Illuminate\Support\Facades\Validator;

class YayasanController extends Controller
{
    /**
     * Membuat data yayasan baru jika belum ada,
     * atau memperbarui data yang sudah ada
     */
    public function createOrUpdate(Request $request)
    {
        // Validasi request
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'deskripsi' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek apakah sudah ada data yayasan
        $yayasan = Yayasan::first();
        $isNew = false;

        if (!$yayasan) {
            $yayasan = new Yayasan();
            $isNew = true;
            
            // Generate kode secara otomatis jika buat baru
            if (!$request->filled('kode')) {
                $kode = strtoupper(substr(str_replace(' ', '', $request->nama), 0, 3)) . '-' . rand(100, 999);
                $request->merge(['kode' => $kode]);
            }
        }

        // Set status default jika tidak disediakan
        if (!$request->filled('status')) {
            $request->merge(['status' => true]);
        }

        // Update data
        $yayasan->fill($request->all());
        $yayasan->save();

        return response()->json([
            'success' => true,
            'message' => $isNew ? 'Data yayasan berhasil dibuat' : 'Data yayasan berhasil diperbarui',
            'data' => $yayasan
        ]);
    }

    /**
     * Mendapatkan data yayasan
     */
    public function get()
    {
        $yayasan = Yayasan::with('lembagas')->first();
        
        if (!$yayasan) {
            return response()->json([
                'success' => false,
                'message' => 'Data yayasan tidak ditemukan'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $yayasan
        ]);
    }
}
