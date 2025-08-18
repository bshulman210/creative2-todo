<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index(Request $request): \Inertia\Response
    {
        $query = Task::where('user_id', $request->user()->id)->orderBy('position');
        return Inertia::render('Dashboard', [
            'todo' => $query->clone()->where('is_completed', false)->get(),
            'done' => $query->clone()->where('is_completed', true)->latest('completed_at')->take(50)->get(),
        ]);
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $data = $request->validate(['title' => 'required|string|max:255']);

        $max = Task::where('user_id', $request->user()->id)->max('position') ?? 0;

        $request->user()->tasks()->create([
            'title' => $data['title'],
            'position' => $max + 1,
        ]);

        return back()->with('success', 'Task added.');
    }

    public function update(Request $request, Task $task): \Illuminate\Http\RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'notes' => 'nullable|string',
            'due_on' => 'nullable|date',
        ]);
        $task->update($data);
        return back();
    }

    public function destroy(Request $request, Task $task): \Illuminate\Http\RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        $task->delete();
        return back();
    }

    public function toggle(Request $request, Task $task): \Illuminate\Http\RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        $done = !$task->is_completed;
        $task->update([
            'is_completed' => $done,
            'completed_at' => $done ? now() : null,
        ]);

        return back();
    }
}
