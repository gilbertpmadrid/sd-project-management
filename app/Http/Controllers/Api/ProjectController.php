<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Models\Activity;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Project::class);

        $query = Project::with(['tasks'])
            ->when(!$request->user()->isAdmin(), function ($q) use ($request) {
                $q->where('user_id', $request->user()->id);
            });

        return ProjectResource::collection($query->paginate());
    }

    public function store(StoreProjectRequest $request)
    {
        $this->authorize('create', Project::class);

        $project = Project::create([
            'user_id' => $request->user()->id,
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'deadline' => $request->input('deadline'),
        ]);

        Activity::create([
            'user_id' => $request->user()->id,
            'action' => 'project_created',
            'subject_type' => Project::class,
            'subject_id' => $project->id,
            'changes' => $project->toArray(),
        ]);

        return (new ProjectResource($project->load('tasks')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);
        return new ProjectResource($project->load('tasks'));
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $original = $project->getOriginal();
        $project->update($request->validated());

        Activity::create([
            'user_id' => $request->user()->id,
            'action' => 'project_updated',
            'subject_type' => Project::class,
            'subject_id' => $project->id,
            'changes' => ['before' => $original, 'after' => $project->getAttributes()],
        ]);

        return new ProjectResource($project->load('tasks'));
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $project->delete();
        Activity::create([
            'user_id' => request()->user()->id,
            'action' => 'project_deleted',
            'subject_type' => Project::class,
            'subject_id' => $project->id,
            'changes' => null,
        ]);
        return response()->noContent();
    }
}
