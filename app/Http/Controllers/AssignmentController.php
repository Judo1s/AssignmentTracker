<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = auth()->user()->assignments()->orderBy('due_date', 'asc')->get();
        return view('dashboard', compact('assignments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'course_code' => 'required|string|max:20',
            'due_date' => 'required|date',
            'priority' => 'required|in:Low,Medium,High',
            'description' => 'nullable|string',
        ]);

        $validated['status'] = 'To Do';

        auth()->user()->assignments()->create($validated);

        return response()->json(['message' => 'Assignment created successfully']);
    }

    public function update(Request $request, $id)
    {
        $assignment = auth()->user()->assignments()->findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'course_code' => 'sometimes|string|max:20',
            'due_date' => 'sometimes|date',
            'priority' => 'sometimes|in:Low,Medium,High',
            'status' => 'sometimes|in:To Do,In Progress,Completed',
            'description' => 'nullable|string',
        ]);

        $assignment->update($validated);

        return response()->json(['message' => 'Assignment updated successfully']);
    }

    public function destroy($id)
    {
        $assignment = auth()->user()->assignments()->findOrFail($id);
        $assignment->delete();

        return response()->json(['message' => 'Assignment deleted successfully']);
    }
}
