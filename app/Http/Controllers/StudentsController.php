<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grupe;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    /**
     * Rodyti visus nepašalintus studentus.
     */
    public function index()
    {
        $students = Student::with('grupe')->paginate(20);
        return view('students.index', compact('students'));
    }

    /**
     * Rodyti naujo studento kūrimo formą.
     */
    public function create()
    {
        $grupes = Grupe::all();
        return view('students.create', compact('grupes'));
    }

    /**
     * Išsaugoti naują studentą.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'grupe_id' => 'required|exists:grupes,id',
            'gim_data' => 'nullable|date',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Studentas sėkmingai pridėtas.');
    }

    /**
     * Rodyti vieno studento informaciją.
     */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    /**
     * Rodyti studento redagavimo formą.
     */
    public function edit(Student $student)
    {
        $grupes = Grupe::all();
        return view('students.edit', compact('student', 'grupes'));
    }

    /**
     * Atnaujinti studento duomenis.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'grupe_id' => 'required|exists:grupes,id',
            'gim_data' => 'nullable|date',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Studento duomenys atnaujinti.');
    }

    /**
     * Pažymėti studentą kaip ištrintą (Soft Delete).
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Studentas buvo pažymėtas kaip ištrintas.');
    }

    /**
     * Rodyti tik ištrintus (Soft Delete) studentus.
     */
    public function trashed()
    {
        $students = Student::onlyTrashed()->with('grupe')->paginate(20);
        return view('students.trashed', compact('students'));
    }

    /**
     * Atkurti ištrintą studentą.
     */
    public function restore($id)
    {
        Student::withTrashed()->findOrFail($id)->restore();

        return redirect()->route('students.trashed')->with('success', 'Studentas atkurtas!');
    }

    /**
     * Visiškai ištrinti studentą iš duomenų bazės.
     */
    public function forceDelete($id)
    {
        Student::withTrashed()->findOrFail($id)->forceDelete();

        return redirect()->route('students.trashed')->with('success', 'Studentas visam laikui pašalintas.');
    }
}