<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use App\Exports\TodosExport;
use Maatwebsite\Excel\Facades\Excel;

class TodoController extends Controller
{
    /**
     * Create a new Todo
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'assignee' => 'nullable|string',
            'due_date' => 'required|date|after_or_equal:today',
            'time_tracked' => 'nullable|numeric',
            'status' => 'nullable|in:pending,open,in_progress,completed',
            'priority' => 'required|in:low,medium,high',
        ]);

        $todo = Todo::create([
            'title' => $validated['title'],
            'assignee' => $validated['assignee'] ?? null,
            'due_date' => $validated['due_date'],
            'time_tracked' => $validated['time_tracked'] ?? 0,
            'status' => $validated['status'] ?? 'pending',
            'priority' => $validated['priority'],
        ]);

        return response()->json($todo, 201);
    }

    public function export(Request $request)
{
    $query = Todo::query();

    if ($request->filled('title')) {
        $query->where('title', 'like', '%' . $request->title . '%');
    }

    if ($request->filled('assignee')) {
        $query->whereIn('assignee', explode(',', $request->assignee));
    }

    if ($request->filled('start') && $request->filled('end')) {
        $query->whereBetween('due_date', [$request->start, $request->end]);
    }

    if ($request->filled('min') && $request->filled('max')) {
        $query->whereBetween('time_tracked', [$request->min, $request->max]);
    }

    if ($request->filled('status')) {
        $query->whereIn('status', explode(',', $request->status));
    }

    if ($request->filled('priority')) {
        $query->whereIn('priority', explode(',', $request->priority));
    }

    $todos = $query->get();

    return Excel::download(
        new TodosExport($todos),
        'todos-report.xlsx'
    );
}

}
