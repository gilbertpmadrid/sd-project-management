<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use App\Models\Activity;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $this->authorize('view', $project);
        $tasks = $project->tasks()->latest()->paginate();
        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request, Project $project)
    {
        $this->authorize('update', $project);
        $task = $project->tasks()->create($request->validated());

        Activity::create([
            'user_id' => $request->user()->id,
            'action' => 'task_created',
            'subject_type' => Task::class,
            'subject_id' => $task->id,
            'changes' => $task->toArray(),
        ]);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Project $project, Task $task)
    {
        $this->authorize('view', $task);
        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Project $project, Task $task)
    {
        $this->authorize('update', $task);
        $original = $task->getOriginal();
        $task->update($request->validated());

        Activity::create([
            'user_id' => $request->user()->id,
            'action' => 'task_updated',
            'subject_type' => Task::class,
            'subject_id' => $task->id,
            'changes' => ['before' => $original, 'after' => $task->getAttributes()],
        ]);
        return new TaskResource($task);
    }

    public function destroy(Project $project, Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        Activity::create([
            'user_id' => request()->user()->id,
            'action' => 'task_deleted',
            'subject_type' => Task::class,
            'subject_id' => $task->id,
            'changes' => null,
        ]);
        return response()->noContent();
    }
}
