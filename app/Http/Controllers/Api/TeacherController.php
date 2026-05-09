<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        return response()->json(Teacher::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string',
            'email'     => 'required|email|unique:teachers,email',
            'specialty' => 'required|string',
        ]);

        $teacher = Teacher::create($validated);
        return response()->json($teacher, 201);
    }

    public function show(string $id)
    {
        $teacher = Teacher::findOrFail($id);
        return response()->json($teacher);
    }

    public function update(Request $request, string $id)
    {
        $teacher = Teacher::findOrFail($id);

        $validated = $request->validate([
            'name'      => 'sometimes|string',
            'email'     => 'sometimes|email|unique:teachers,email,' . $id,
            'specialty' => 'sometimes|string',
        ]);

        $teacher->update($validated);
        return response()->json($teacher);
    }

    public function destroy(string $id)
    {
        Teacher::findOrFail($id)->delete();
        return response()->json(['message' => 'Teacher deleted']);
    }
}