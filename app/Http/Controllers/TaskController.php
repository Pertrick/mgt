<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $tasks = auth()->user()->tasks()->orderByPriority()->get();
       return Inertia::render('task.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('task.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskStoreRequest $request)
    {
        $request->validated();

        auth()->user()->tasks()->create($request->only('name', 'priority'));

        return to_route('tasks.index')->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::findOrFail($id);
        return Inertia::render('task.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Task::findOrFail($id);
        
        if($task->user_id !== auth()->id()){
            abort(403, 'Unauthorized');
        }

        return Inertia::render('task.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaskUpdateRequest $request, string $id)
    {
        $task = Task::findOrFail($id);

        if($task->user_id !== auth()->id()){
            abort(403, 'Unauthorized');
        }

        $request->validated();
        $task->update($request->only('name', 'priority'));
        return to_route('tasks.index')->with('success', 'Task deleted successfully.');;


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);

        if ($task->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $task->delete();

        return to_oute('tasks.index')->with('success', 'Task deleted successfully.');
    }

}
