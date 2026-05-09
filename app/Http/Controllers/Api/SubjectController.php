<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        return response()->json(Subject::with('teacher')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string',
            'credits'    => 'required|integer|min:1|max:12',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $subject = Subject::create($validated);
        return response()->json($subject->load('teacher'), 201);
    }

    public function show(string $id)
    {
        $subject = Subject::with('teacher')->findOrFail($id);
        return response()->json($subject);
    }

    public function update(Request $request, string $id)
    {
        $subject = Subject::findOrFail($id);

        $validated = $request->validate([
            'name'       => 'sometimes|string',
            'credits'    => 'sometimes|integer|min:1|max:12',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $subject->update($validated);
        return response()->json($subject->load('teacher'));
    }

    public function destroy(string $id)
    {
        Subject::findOrFail($id)->delete();
        return response()->json(['message' => 'Subject deleted']);
    }
}