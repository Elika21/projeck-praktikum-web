<?php

namespace App\Http\Controllers;

use App\Ai\Agents\AcademicAgent;
use App\Models\Major;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MajorController extends Controller
{
    public function index()
    {
        $majors = Major::all();
        return view('majors.index', compact('majors'));
    }

    public function create()
    {
        return view('majors.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'required|string|max:10|unique:majors,code',
            'description' => 'nullable|string',
        ]);

        Major::create($validatedData);

        return redirect()->route('majors.index')
            ->with('success', 'Major added successfully!');
    }

    /**
     * Menampilkan detail jurusan.
     * Jika error 'route(string, null)', pastikan parameter $major tidak kosong.
     */
    public function show($id)
    {
        // Menggunakan findOrFail lebih aman jika Binding bermasalah
        $major = Major::findOrFail($id);
        return view('majors.show', compact('major'));
    }

    public function edit($id)
    {
        $major = Major::findOrFail($id);
        return view('majors.edit', compact('major'));
    }

    public function update(Request $request, $id)
    {
        $major = Major::findOrFail($id);

        $validatedData = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'required|string|max:10|unique:majors,code,' . $major->id,
            'description' => 'nullable|string',
        ]);

        $major->update($validatedData);

        return redirect()->route('majors.index')
            ->with('success', 'Major updated successfully!');
    }

    public function destroy($id)
    {
        $major = Major::findOrFail($id);
        $major->delete();

        return redirect()->route('majors.index')
            ->with('success', 'Major deleted successfully!');
    }

    public function majorInsights()
    {
        // Gunakan eager loading 'major' dan select spesifik
        $stats = Student::with('major')
            ->select('major_id', 'status', DB::raw('count(*) as total'))
            ->groupBy('major_id', 'status')
            ->get();

        $dataTeks = $stats->map(function ($item) {
            // Gunakan null-safe operator untuk menghindari error
            $namaJurusan = $item->major?->name ?? 'Unknown';
            return "- Jurusan {$namaJurusan}: Status {$item->status} berjumlah {$item->total} orang";
        })->implode("\n");

        try {
            $insight = AcademicAgent::make()->prompt(
                "Berikut adalah data statistik mahasiswa berdasarkan jurusan dan status akademik:\n\n" . 
                $dataTeks . 
                "\n\nBerikan analisis kondisi tiap jurusan, tren akademik, dan saran strategis dalam format markdown."
            );
        } catch (\Exception $e) {
            $insight = "Gagal mengambil insight: " . $e->getMessage();
        }

        return view('majors.insight', compact('insight', 'stats'));
    }
}