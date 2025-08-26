<?php

namespace App\Http\Controllers;

use App\Models\EmployeeSkill;
use App\Http\Requests\StoreEmployeeSkillRequest;
use App\Http\Requests\UpdateEmployeeSkillRequest;
use App\Http\Resources\EmployeeSkillResource;
use App\Http\Resources\EmployeeSkillCollection;
use App\Actions\EmployeeSkill\CreateEmployeeSkillAction;
use App\Actions\EmployeeSkill\UpdateEmployeeSkillAction;
use App\Actions\EmployeeSkill\DeleteEmployeeSkillAction;
use App\Actions\EmployeeSkill\GetEmployeeSkillsAction;
use App\Actions\EmployeeSkill\EndorseSkillAction;
use App\Actions\EmployeeSkill\GetSkillsByEmployeeAction;
use App\Actions\EmployeeSkill\GetEmployeesBySkillAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EmployeeSkillController extends Controller
{
    public function __construct(
        private CreateEmployeeSkillAction $createEmployeeSkillAction,
        private UpdateEmployeeSkillAction $updateEmployeeSkillAction,
        private DeleteEmployeeSkillAction $deleteEmployeeSkillAction,
        private GetEmployeeSkillsAction $getEmployeeSkillsAction,
        private EndorseSkillAction $endorseSkillAction,
        private GetSkillsByEmployeeAction $getSkillsByEmployeeAction,
        private GetEmployeesBySkillAction $getEmployeesBySkillAction
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only([
            'employee_id', 'skill_id', 'proficiency_level', 'search', 
            'min_endorsements', 'max_endorsements', 'endorsed_only', 'per_page'
        ]);
        $employeeSkills = $this->getEmployeeSkillsAction->execute($filters);

        return new EmployeeSkillCollection($employeeSkills);
    }

    public function store(StoreEmployeeSkillRequest $request)
    {
        try {
            $employeeSkill = $this->createEmployeeSkillAction->execute($request->validated());
            
            return new EmployeeSkillResource($employeeSkill);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function show(EmployeeSkill $employeeSkill)
    {
        $employeeSkill->load(['employee', 'skill']);
        return new EmployeeSkillResource($employeeSkill);
    }

    public function update(UpdateEmployeeSkillRequest $request, EmployeeSkill $employeeSkill)
    {
        try {
            $employeeSkill = $this->updateEmployeeSkillAction->execute($employeeSkill, $request->validated());
            
            return new EmployeeSkillResource($employeeSkill);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function destroy(EmployeeSkill $employeeSkill)
    {
        $this->deleteEmployeeSkillAction->execute($employeeSkill);
        return response()->json(['message' => 'Employee skill deleted successfully']);
    }

    public function endorse(EmployeeSkill $employeeSkill)
    {
        $employeeSkill = $this->endorseSkillAction->execute($employeeSkill);
        
        return new EmployeeSkillResource($employeeSkill);
    }

    public function getByEmployee(int $employeeId)
    {
        $employeeSkills = $this->getSkillsByEmployeeAction->execute($employeeId);
        
        return EmployeeSkillResource::collection($employeeSkills);
    }

    public function getBySkill(int $skillId)
    {
        $employeeSkills = $this->getEmployeesBySkillAction->execute($skillId);
        
        return EmployeeSkillResource::collection($employeeSkills);
    }

    public function getTopEndorsed(Request $request)
    {
        $limit = $request->get('limit', 10);
        
        $employeeSkills = EmployeeSkill::with(['employee', 'skill'])
                                     ->where('endorsements_count', '>', 0)
                                     ->orderBy('endorsements_count', 'desc')
                                     ->limit($limit)
                                     ->get();
        
        return EmployeeSkillResource::collection($employeeSkills);
    }

    public function getProficiencyStats()
    {
        $stats = EmployeeSkill::selectRaw('proficiency_level, COUNT(*) as count')
                             ->whereNotNull('proficiency_level')
                             ->groupBy('proficiency_level')
                             ->orderBy('proficiency_level')
                             ->get();
        
        return response()->json(['proficiency_stats' => $stats]);
    }

    public function getEndorsementStats()
    {
        $stats = [
            'total_endorsements' => EmployeeSkill::sum('endorsements_count'),
            'avg_endorsements' => EmployeeSkill::avg('endorsements_count'),
            'max_endorsements' => EmployeeSkill::max('endorsements_count'),
            'skills_with_endorsements' => EmployeeSkill::where('endorsements_count', '>', 0)->count(),
            'skills_without_endorsements' => EmployeeSkill::where('endorsements_count', 0)->count(),
        ];
        
        return response()->json(['endorsement_stats' => $stats]);
    }
}
