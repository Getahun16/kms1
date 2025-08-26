<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\ProjectCollection;
use App\Actions\Project\CreateProjectAction;
use App\Actions\Project\UpdateProjectAction;
use App\Actions\Project\DeleteProjectAction;
use App\Actions\Project\GetProjectsAction;
use App\Actions\Project\GetEmployeeProjectsAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProjectController extends Controller
{
    public function __construct(
        private CreateProjectAction $createProjectAction,
        private UpdateProjectAction $updateProjectAction,
        private DeleteProjectAction $deleteProjectAction,
        private GetProjectsAction $getProjectsAction,
        private GetEmployeeProjectsAction $getEmployeeProjectsAction
    ) {
        $this->middleware('permission:view projects')->only(['index', 'show', 'getByEmployee', 'getOngoingProjects', 'getCompletedProjects', 'getUpcomingProjects']);
        $this->middleware('permission:create projects')->only('store');
        $this->middleware('permission:edit projects')->only('update');
        $this->middleware('permission:delete projects')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['employee_id', 'project_name', 'role', 'search', 'ongoing_only', 'completed_only', 'status', 'per_page']);
        $projects = $this->getProjectsAction->execute($filters);

        return new ProjectCollection($projects);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $project = $this->createProjectAction->execute($request->validated());
        
        return new ProjectResource($project);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $project->load('employee');
        return new ProjectResource($project);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        $project = $this->updateProjectAction->execute($project, $request->validated());
        
        return new ProjectResource($project);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $this->deleteProjectAction->execute($project);
        return response()->json(['message' => 'Project deleted successfully']);
    }

    public function getByEmployee(int $employeeId)
    {
        $projects = $this->getEmployeeProjectsAction->execute($employeeId);
        
        return ProjectResource::collection($projects);
    }

    public function getOngoingProjects()
    {
        $projects = Project::whereNull('end_date')
                          ->where('start_date', '<=', now())
                          ->with('employee')
                          ->orderBy('start_date', 'desc')
                          ->get();
        
        return ProjectResource::collection($projects);
    }

    public function getCompletedProjects()
    {
        $projects = Project::whereNotNull('end_date')
                          ->where('end_date', '<=', now())
                          ->with('employee')
                          ->orderBy('end_date', 'desc')
                          ->get();
        
        return ProjectResource::collection($projects);
    }

    public function getUpcomingProjects()
    {
        $projects = Project::where('start_date', '>', now())
                          ->with('employee')
                          ->orderBy('start_date', 'asc')
                          ->get();
        
        return ProjectResource::collection($projects);
    }
}
