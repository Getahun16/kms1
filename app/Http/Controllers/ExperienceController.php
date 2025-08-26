<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Http\Requests\StoreExperienceRequest;
use App\Http\Requests\UpdateExperienceRequest;
use App\Http\Resources\ExperienceResource;
use App\Http\Resources\ExperienceCollection;
use App\Actions\Experience\CreateExperienceAction;
use App\Actions\Experience\UpdateExperienceAction;
use App\Actions\Experience\DeleteExperienceAction;
use App\Actions\Experience\GetExperiencesAction;
use App\Actions\Experience\GetEmployeeExperiencesAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ExperienceController extends Controller
{
    public function __construct(
        private CreateExperienceAction $createExperienceAction,
        private UpdateExperienceAction $updateExperienceAction,
        private DeleteExperienceAction $deleteExperienceAction,
        private GetExperiencesAction $getExperiencesAction,
        private GetEmployeeExperiencesAction $getEmployeeExperiencesAction
    ) {
        $this->middleware('permission:view experiences')->only(['index', 'show', 'getByEmployee', 'getCurrentExperiences']);
        $this->middleware('permission:create experiences')->only('store');
        $this->middleware('permission:edit experiences')->only('update');
        $this->middleware('permission:delete experiences')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['employee_id', 'company', 'position', 'search', 'current_only', 'per_page']);
        $experiences = $this->getExperiencesAction->execute($filters);

        return new ExperienceCollection($experiences);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExperienceRequest $request)
    {
        $experience = $this->createExperienceAction->execute($request->validated());
        
        return new ExperienceResource($experience);
    }

    /**
     * Display the specified resource.
     */
    public function show(Experience $experience)
    {
        $experience->load('employee');
        return new ExperienceResource($experience);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExperienceRequest $request, Experience $experience)
    {
        $experience = $this->updateExperienceAction->execute($experience, $request->validated());
        
        return new ExperienceResource($experience);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Experience $experience)
    {
        $this->deleteExperienceAction->execute($experience);
        return response()->json(['message' => 'Experience deleted successfully']);
    }

    public function getByEmployee(int $employeeId)
    {
        $experiences = $this->getEmployeeExperiencesAction->execute($employeeId);
        
        return ExperienceResource::collection($experiences);
    }

    public function getCurrentExperiences()
    {
        $experiences = Experience::whereNull('end_date')
                                ->with('employee')
                                ->orderBy('start_date', 'desc')
                                ->get();
        
        return ExperienceResource::collection($experiences);
    }
}
