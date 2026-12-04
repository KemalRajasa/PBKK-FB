<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        // shortcut: no pagination, add paginate() when the list gets long
        return view('tasks', ['tasks' => Task::latest('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Task::create($request->validate(['title' => 'required|string|max:255']));

        return redirect('/');
    }

    public function update(Task $task): RedirectResponse
    {
        // is_done is not fillable, so it is set explicitly
        $task->forceFill(['is_done' => ! $task->is_done])->save();

        return redirect('/');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect('/');
    }
}
