<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\SoalUjian;
use App\Models\UjianOnline;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SoalUjianController extends Controller
{
    public function index($lembagaId, $ujianId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)->findOrFail($ujianId);
        
        $soalList = SoalUjian::where('ujian_online_id', $ujianId)
            ->orderBy('urutan', 'asc')
            ->get();

        return view('lembaga.ujian-online.soal.index', compact('lembaga', 'ujianOnline', 'soalList'));
    }

    public function create($lembagaId, $ujianId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)->findOrFail($ujianId);
        
        // Get next order number
        $nextUrutan = SoalUjian::where('ujian_online_id', $ujianId)->max('urutan') + 1;

        return view('lembaga.soal-ujian.create', compact('lembaga', 'ujianOnline', 'nextUrutan'));
    }

    public function store(Request $request, $lembagaId, $ujianId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)->findOrFail($ujianId);

        $rules = [
            'pertanyaan' => 'required|string',
            'tipe_soal' => 'required|in:pilihan_ganda,essay,benar_salah',
            'bobot_nilai' => 'required|numeric|min:0.1|max:100',
            'urutan' => 'required|integer|min:1',
            'penjelasan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];

        // Add specific validation based on question type
        if ($request->tipe_soal === 'pilihan_ganda') {
            $rules['pilihan_a'] = 'required|string';
            $rules['pilihan_b'] = 'required|string';
            $rules['pilihan_c'] = 'required|string';
            $rules['pilihan_d'] = 'required|string';
            $rules['jawaban_benar'] = 'required|in:0,1,2,3';
        } elseif ($request->tipe_soal === 'benar_salah') {
            $rules['jawaban_benar'] = 'required|in:benar,salah';
        } elseif ($request->tipe_soal === 'essay') {
            $rules['jawaban_benar'] = 'nullable|string';
        }

        $request->validate($rules);

        $data = [
            'ujian_online_id' => $ujianId,
            'pertanyaan' => $request->pertanyaan,
            'tipe_soal' => $request->tipe_soal,
            'bobot_nilai' => $request->bobot_nilai,
            'urutan' => $request->urutan,
            'penjelasan' => $request->penjelasan,
            'status' => true
        ];

        // Handle different question types
        if ($request->tipe_soal === 'pilihan_ganda') {
            $data['pilihan_jawaban'] = [
                $request->pilihan_a,
                $request->pilihan_b,
                $request->pilihan_c,
                $request->pilihan_d
            ];
            $data['jawaban_benar'] = $request->jawaban_benar;
        } elseif ($request->tipe_soal === 'benar_salah') {
            $data['jawaban_benar'] = $request->jawaban_benar;
        } else {
            $data['jawaban_benar'] = $request->jawaban_benar;
        }

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $imagePath = $request->file('gambar')->store('soal-ujian', 'public');
            $data['gambar'] = $imagePath;
        }

        SoalUjian::create($data);

        return redirect()->route('lembaga.ujian-online.soal.index', [
            'lembaga' => $lembagaId,
            'ujian_online' => $ujianId
        ])->with('success', 'Soal berhasil ditambahkan.');
    }

    public function show($lembagaId, $ujianId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)->findOrFail($ujianId);
        $soalUjian = SoalUjian::where('ujian_online_id', $ujianId)->findOrFail($id);

        return view('lembaga.soal-ujian.show', compact('lembaga', 'ujianOnline', 'soalUjian'));
    }

    public function edit($lembagaId, $ujianId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)->findOrFail($ujianId);
        $soalUjian = SoalUjian::where('ujian_online_id', $ujianId)->findOrFail($id);

        return view('lembaga.soal-ujian.edit', compact('lembaga', 'ujianOnline', 'soalUjian'));
    }

    public function update(Request $request, $lembagaId, $ujianId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)->findOrFail($ujianId);
        $soalUjian = SoalUjian::where('ujian_online_id', $ujianId)->findOrFail($id);

        $rules = [
            'pertanyaan' => 'required|string',
            'tipe_soal' => 'required|in:pilihan_ganda,essay,benar_salah',
            'bobot_nilai' => 'required|numeric|min:0.1|max:100',
            'urutan' => 'required|integer|min:1',
            'penjelasan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];

        // Add specific validation based on question type
        if ($request->tipe_soal === 'pilihan_ganda') {
            $rules['pilihan_a'] = 'required|string';
            $rules['pilihan_b'] = 'required|string';
            $rules['pilihan_c'] = 'required|string';
            $rules['pilihan_d'] = 'required|string';
            $rules['jawaban_benar'] = 'required|in:0,1,2,3';
        } elseif ($request->tipe_soal === 'benar_salah') {
            $rules['jawaban_benar'] = 'required|in:benar,salah';
        } elseif ($request->tipe_soal === 'essay') {
            $rules['jawaban_benar'] = 'nullable|string';
        }

        $request->validate($rules);

        $data = [
            'pertanyaan' => $request->pertanyaan,
            'tipe_soal' => $request->tipe_soal,
            'bobot_nilai' => $request->bobot_nilai,
            'urutan' => $request->urutan,
            'penjelasan' => $request->penjelasan
        ];

        // Handle different question types
        if ($request->tipe_soal === 'pilihan_ganda') {
            $data['pilihan_jawaban'] = [
                $request->pilihan_a,
                $request->pilihan_b,
                $request->pilihan_c,
                $request->pilihan_d
            ];
            $data['jawaban_benar'] = $request->jawaban_benar;
        } elseif ($request->tipe_soal === 'benar_salah') {
            $data['jawaban_benar'] = $request->jawaban_benar;
        } else {
            $data['jawaban_benar'] = $request->jawaban_benar;
        }

        // Handle image upload
        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($soalUjian->gambar) {
                Storage::disk('public')->delete($soalUjian->gambar);
            }
            $imagePath = $request->file('gambar')->store('soal-ujian', 'public');
            $data['gambar'] = $imagePath;
        }

        $soalUjian->update($data);

        return redirect()->route('lembaga.ujian-online.soal.index', [
            'lembaga' => $lembagaId,
            'ujian_online' => $ujianId
        ])->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy($lembagaId, $ujianId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)->findOrFail($ujianId);
        $soalUjian = SoalUjian::where('ujian_online_id', $ujianId)->findOrFail($id);

        // Delete image if exists
        if ($soalUjian->gambar) {
            Storage::disk('public')->delete($soalUjian->gambar);
        }

        $soalUjian->delete();

        return redirect()->route('lembaga.ujian-online.soal.index', [
            'lembaga' => $lembagaId,
            'ujian_online' => $ujianId
        ])->with('success', 'Soal berhasil dihapus.');
    }

    public function reorder(Request $request, $lembagaId, $ujianId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)->findOrFail($ujianId);

        $soalIds = $request->input('soal_ids', []);
        
        foreach ($soalIds as $index => $soalId) {
            SoalUjian::where('id', $soalId)
                ->where('ujian_online_id', $ujianId)
                ->update(['urutan' => $index + 1]);
        }

        return response()->json(['message' => 'Urutan soal berhasil diperbarui']);
    }

    public function downloadTemplate($lembagaId, $ujianId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)->findOrFail($ujianId);

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_soal_' . $ujianOnline->judul . '.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // Write UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // CSV Headers
            fputcsv($file, [
                'pertanyaan',
                'tipe_soal',
                'pilihan_a',
                'pilihan_b', 
                'pilihan_c',
                'pilihan_d',
                'jawaban_benar',
                'penjelasan',
                'bobot_nilai'
            ]);

            // Sample data
            fputcsv($file, [
                'Hasil dari 2 + 3 × 4 adalah...',
                'pilihan_ganda',
                '14',
                '20',
                '11',
                '24',
                'A',
                'Sesuai aturan operasi hitung: 3 × 4 = 12, kemudian 2 + 12 = 14',
                '5'
            ]);

            fputcsv($file, [
                'Ibukota negara Indonesia adalah...',
                'pilihan_ganda',
                'Jakarta',
                'Bandung',
                'Surabaya',
                'Medan',
                'A',
                'Jakarta adalah ibukota negara Indonesia.',
                '3'
            ]);

            fputcsv($file, [
                'Sebutkan 3 ciri-ciri makhluk hidup!',
                'essay',
                '',
                '',
                '',
                '',
                'Bernapas, bergerak, berkembang biak, tumbuh, memerlukan makanan, peka terhadap rangsang, mengeluarkan zat sisa',
                'Ciri-ciri makhluk hidup antara lain: bernapas, bergerak, berkembang biak, tumbuh dan berkembang, memerlukan makanan, peka terhadap rangsang, dan mengeluarkan zat sisa.',
                '10'
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request, $lembagaId, $ujianId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)->findOrFail($ujianId);

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file');
        $csvData = array_map('str_getcsv', file($file->getPathname()));
        
        // Remove header row
        $header = array_shift($csvData);
        
        $imported = 0;
        $errors = [];
        $nextUrutan = SoalUjian::where('ujian_online_id', $ujianId)->max('urutan') + 1;

        foreach ($csvData as $index => $row) {
            $rowNumber = $index + 2; // +2 because we removed header and array is 0-indexed
            
            try {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                // Validate required fields
                if (empty($row[0]) || empty($row[1])) {
                    $errors[] = "Baris {$rowNumber}: Pertanyaan dan tipe soal wajib diisi";
                    continue;
                }

                $tipe_soal = strtolower(trim($row[1]));
                $pilihan_jawaban = null;
                $jawaban_benar = trim($row[6]);

                // Validate tipe soal
                if (!in_array($tipe_soal, ['pilihan_ganda', 'essay', 'benar_salah', 'isian_singkat'])) {
                    $errors[] = "Baris {$rowNumber}: Tipe soal tidak valid. Gunakan: pilihan_ganda, essay, benar_salah, atau isian_singkat";
                    continue;
                }

                // Process pilihan ganda
                if ($tipe_soal === 'pilihan_ganda') {
                    $pilihan_jawaban = [
                        trim($row[2]), // pilihan A
                        trim($row[3]), // pilihan B
                        trim($row[4]), // pilihan C
                        trim($row[5])  // pilihan D
                    ];

                    // Validate all options are filled
                    if (empty($row[2]) || empty($row[3]) || empty($row[4]) || empty($row[5])) {
                        $errors[] = "Baris {$rowNumber}: Semua pilihan A-D harus diisi untuk soal pilihan ganda";
                        continue;
                    }

                    // Convert jawaban to index
                    $jawaban_upper = strtoupper($jawaban_benar);
                    if (in_array($jawaban_upper, ['A', 'B', 'C', 'D'])) {
                        $jawaban_benar = array_search($jawaban_upper, ['A', 'B', 'C', 'D']);
                    } else {
                        $errors[] = "Baris {$rowNumber}: Jawaban benar harus A, B, C, atau D untuk soal pilihan ganda";
                        continue;
                    }
                }

                // Process benar_salah
                if ($tipe_soal === 'benar_salah') {
                    $pilihan_jawaban = ['Benar', 'Salah'];
                    $jawaban_upper = strtoupper($jawaban_benar);
                    if (in_array($jawaban_upper, ['BENAR', 'SALAH', 'B', 'S'])) {
                        $jawaban_benar = in_array($jawaban_upper, ['BENAR', 'B']) ? '0' : '1';
                    } else {
                        $errors[] = "Baris {$rowNumber}: Jawaban benar harus 'Benar' atau 'Salah' untuk soal benar/salah";
                        continue;
                    }
                }

                // Validate bobot nilai
                $bobot_nilai = !empty($row[8]) ? floatval($row[8]) : 1.0;
                if ($bobot_nilai <= 0) {
                    $bobot_nilai = 1.0;
                }

                // Create soal
                SoalUjian::create([
                    'ujian_online_id' => $ujianId,
                    'pertanyaan' => trim($row[0]),
                    'tipe_soal' => $tipe_soal,
                    'pilihan_jawaban' => $pilihan_jawaban,
                    'jawaban_benar' => $jawaban_benar,
                    'penjelasan' => !empty($row[7]) ? trim($row[7]) : null,
                    'bobot_nilai' => $bobot_nilai,
                    'urutan' => $nextUrutan++,
                    'status' => true
                ]);

                $imported++;

            } catch (\Exception $e) {
                $errors[] = "Baris {$rowNumber}: " . $e->getMessage();
            }
        }

        if ($imported > 0) {
            $message = "Berhasil import {$imported} soal";
            if (!empty($errors)) {
                return redirect()->back()->with('success', $message)->with('import_errors', $errors);
            }
            return redirect()->back()->with('success', $message);
        } else {
            return redirect()->back()->with('error', 'Tidak ada soal yang berhasil diimport')->with('import_errors', $errors);
        }
    }
}
