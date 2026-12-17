<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    /**
     * Temporary index used by Dashboard (S1.3).
     * In S2.3 this becomes the Inbox view + on-load stale sync.
     */
    public function index(Request $request)
    {
        $tasks = Task::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        return Inertia::render('Dashboard', ['tasks' => $tasks]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'               => ['required', 'string', 'max:255'],
            'description'         => ['nullable', 'string'],
            'priority'            => ['required', 'in:low,medium,high'],
            'due_at'              => ['nullable', 'date'],
            'status'              => ['sometimes', 'in:inbox,completed'],
            'notification_offset' => ['nullable', 'integer', 'min:0'],
            'snooze_duration'     => ['nullable', 'integer', 'min:1'],
        ]);

        $status = $validated['status'] ?? 'inbox';

        Task::create([
            'user_id'             => $request->user()->id,
            'title'               => $validated['title'],
            'description'         => $validated['description'] ?? null,
            'status'              => $status,
            'priority'            => $validated['priority'],
            'due_at'              => $validated['due_at'] ?? null,
            'completed_at'        => $status === 'completed' ? now() : null,
            'notification_offset' => $validated['notification_offset'] ?? null,
            'snooze_duration'     => $validated['snooze_duration'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Task created.');
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        $validated = $request->validate([
            'title'               => ['required', 'string', 'max:255'],
            'description'         => ['nullable', 'string'],
            'priority'            => ['required', 'in:low,medium,high'],
            'due_at'              => ['nullable', 'date'],
            'notification_offset' => ['nullable', 'integer', 'min:0'],
            'snooze_duration'     => ['nullable', 'integer', 'min:1'],
        ]);

        // NOTE: S1.4 will wrap this with RescheduleService so due_at changes
        // append an immutable task_reschedule_logs row. For now, plain save.
        $task->update($validated);

        return redirect()->back()->with('success', 'Task updated.');
    }

    public function complete(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        if ($task->status === 'completed') {
            return redirect()->back(); // idempotent — do not overwrite completed_at
        }

        $task->update([
            'status'       => 'completed',
            'completed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Task completed.');
    }

    /**
     * Extension (not in the blueprint): lets the user reopen a completed task
     * so accidental completions are reversible. Uses the same endpoint pattern
     * as @complete.
     */
    public function uncomplete(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        if ($task->status !== 'completed') {
            return redirect()->back();
        }

        $task->update([
            'status'       => 'inbox',
            'completed_at' => null,
        ]);

        return redirect()->back()->with('success', 'Task reopened.');
    }

    public function destroy(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        // task_reschedule_logs has ON DELETE CASCADE, so related rows follow.
        $task->delete();

        return redirect()->back()->with('success', 'Task deleted.');
    }

    private function authorizeTask(Request $request, Task $task): void
    {
        if ($task->user_id !== $request->user()->id) {
            abort(403);
        }
    }
}