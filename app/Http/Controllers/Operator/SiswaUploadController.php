<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiswaUploadController extends Controller
{
    public function showUploadForm()
    {
        return view('operator.siswa.upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xls,xlsx,pdf|max:2048' // Adjust validation as needed
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();

            // Store the file
            $path = $file->storeAs('uploads/siswa', $filename, 'public');

            // Here you can add processing of the uploaded file (e.g., import data)

            return back()
                ->with('success', 'File uploaded successfully.')
                ->with('file', $filename);
        }

        return back()->with('error', 'File upload failed.');
    }
}
