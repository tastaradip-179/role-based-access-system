<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TaskController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $tasks = $user->isAdmin()
            ? Task::with('assignedUser')->get()
            : Task::where('assigned_to', $user->id)->get();

        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Task::class);

        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'due_at' => 'required|date'
        ]);

        $task = Task::create($data);

        // Auto create event for calendar
        Event::create([
            'task_id' => $task->id,
            'name' => $task->title,
            'date' => $task->due_at->toDateString(),
            'start_time' => $task->due_at->format('H:i'),
            'end_time' => $task->due_at->addHour()->format('H:i'), // 1-hour default
            'user_id' => $task->assigned_to
        ]);

        return response()->json($task, 201);
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        return response()->json($task);
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $task->update($request->only(
            'title',
            'description',
            'status',
            'priority',
            'due_at'
        ));

        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();
        return response()->json(['message' => 'Task deleted']);
    }
}
