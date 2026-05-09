<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return response()->json(Student::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string',
            'email' => 'required|email|unique:students,email',
        ]);

        $student = Student::create($validated);
        return response()->json($student, 201);
    }

    public function show(string $id)
    {
        $student = Student::findOrFail($id);
        return response()->json($student);
    }

    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name'  => 'sometimes|string',
            'email' => 'sometimes|email|unique:students,email,' . $id,
        ]);

        $student->update($validated);
        return response()->json($student);
    }

    public function destroy(string $id)
    {
        Student::findOrFail($id)->delete();
        return response()->json(['message' => 'Student deleted']);
    }
}