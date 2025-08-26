<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Http\Requests\StoreSkillRequest;
use App\Http\Requests\UpdateSkillRequest;
use App\Http\Resources\SkillResource;
use App\Http\Resources\SkillCollection;
use App\Actions\Skill\CreateSkillAction;
use App\Actions\Skill\UpdateSkillAction;
use App\Actions\Skill\DeleteSkillAction;
use App\Actions\Skill\GetSkillsAction;
use App\Actions\Skill\GetPopularSkillsAction;
use App\Actions\Skill\GetSkillsByEmployeeAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SkillController extends Controller
{
    public function __construct(
        private CreateSkillAction $createSkillAction,
        private UpdateSkillAction $updateSkillAction,
        private DeleteSkillAction $deleteSkillAction,
        private GetSkillsAction $getSkillsAction,
        private GetPopularSkillsAction $getPopularSkillsAction,
        private GetSkillsByEmployeeAction $getSkillsByEmployeeAction
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'skill_name', 'with_employees', 'without_employees', 'min_employees', 'per_page']);
        $skills = $this->getSkillsAction->execute($filters);

        return new SkillCollection($skills);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSkillRequest $request)
    {
        $skill = $this->createSkillAction->execute($request->validated());
        
        return new SkillResource($skill);
    }

    /**
     * Display the specified resource.
     */
    public function show(Skill $skill)
    {
        $skill->load(['employees', 'endorsements'])->loadCount('employees');
        return new SkillResource($skill);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSkillRequest $request, Skill $skill)
    {
        $skill = $this->updateSkillAction->execute($skill, $request->validated());
        
        return new SkillResource($skill);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill)
    {
        try {
            $this->deleteSkillAction->execute($skill);
            return response()->json(['message' => 'Skill deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function getPopular(Request $request)
    {
        $limit = $request->get('limit', 10);
        $skills = $this->getPopularSkillsAction->execute($limit);
        
        return SkillResource::collection($skills);
    }

    public function getByEmployee(int $employeeId)
    {
        $skills = $this->getSkillsByEmployeeAction->execute($employeeId);
        
        return SkillResource::collection($skills);
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (empty($query)) {
            return response()->json(['data' => []]);
        }

        $skills = Skill::where('skill_name', 'like', "%{$query}%")
                      ->withCount('employees')
                      ->orderBy('skill_name', 'asc')
                      ->limit(20)
                      ->get();
        
        return SkillResource::collection($skills);
    }

    public function getUnusedSkills()
    {
        $skills = Skill::doesntHave('employees')
                      ->orderBy('skill_name', 'asc')
                      ->get();
        
        return SkillResource::collection($skills);
    }
}
