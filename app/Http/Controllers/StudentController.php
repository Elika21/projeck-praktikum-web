<?php

namespace App\Http\Controllers;

use App\Ai\Agents\AcademicAgent;
use Illuminate\Support\Facades\Gate;
use App\Models\Student;
use App\Models\Major; // Pastikan nama model tunggal jika mengikuti standar
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        if (! Gate::allows('view-student')) {
            abort(403); // Gunakan 403 (Forbidden)
        }
        $students = Student::with('major')->get();
        return view('students.index', compact('students'));
    }

    public function show(string $id)
    {
        if (! Gate::allows('view-student')) {
            abort(403);
        }
        $student = Student::with('major')->findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function create()
    {
        if (! Gate::allows('store-student')) {
            abort(403);
        }
        $majors = Major::all();
        return view('students.create', compact('majors'));
    }

    public function store(Request $request)
    {
        if (! Gate::allows('store-student')) {
            abort(403);
        }

        // MENGISI KODE VALIDASI
        $validated = $request->validate([
        'name'              => 'required|string|max:255',
        'student_id_number' => 'required|unique:students,student_id_number', // Gunakan student_id_number
        'email'             => 'required|email',
        'phone_number'      => 'required',
        'birth_date'        => 'required|date',
        'gender'            => 'required',
        'major_id'          => 'required|exists:majors,id',
        'status'            => 'required', // Gunakan status, bukan class
        ]);

        // MENGISI KODE INSERT DATA
        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student created successfully');
    }

    public function edit(string $id)
    {
        // Sesuaikan nama gate dengan AppServiceProvider (biasanya edit-student)
        if (! Gate::allows('edit-student')) {
            abort(403);
        }
        $student = Student::with('major')->findOrFail($id);
        $majors = Major::all();
        return view('students.edit', compact('student', 'majors'));
    }

    public function update(Request $request, string $id)
    {
        if (! Gate::allows('edit-student')) {
            abort(403);
        }

        // 1. Sesuaikan validasi dengan field yang ada di form Blade
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'student_id_number' => 'required|unique:students,student_id_number,' . $id, // Abaikan unique untuk ID ini sendiri
            'email'             => 'required|email',
            'phone_number'      => 'required',
            'birth_date'        => 'required|date',
            'gender'            => 'required',
            'major_id'          => 'required|exists:majors,id',
            'status'            => 'required', // Gunakan status, bukan class
        ]);

        $student = Student::findOrFail($id);
    
        // 2. Update data
        $student->update($validated);

        // 3. Redirect dengan pesan sukses
        return redirect()->route('students.index')->with('success', 'Student updated successfully');
    }

    public function destroy(string $id)
    {
        // WAJIB tambahkan gate di sini agar Guest tidak bisa menghapus
        if (! Gate::allows('destroy-student')) {
            abort(403);
        }

        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }

    public function analyzeCareer(string $id)
    {
        $student = Student::with('major')->findOrFail($id);

        try {
            $response = AcademicAgent::make()->prompt(
                "Berikan analisis karir untuk {$student->name} dari jurusan {$student->major->name}."
            );
        } catch (\Exception $e) {
            // Ini akan menampilkan pesan error asli di halaman jika terjadi kegagalan API
            return "Error dari AI: " . $e->getMessage();
        }

        return view('students.analysis', [
            'student' => $student,
            'analysis' => $response
        ]);
    }
}