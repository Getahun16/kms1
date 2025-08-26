<?php

namespace App\Http\Controllers;

use App\Models\Endorsement;
use App\Http\Requests\StoreEndorsementRequest;
use App\Http\Requests\UpdateEndorsementRequest;
use App\Http\Resources\EndorsementResource;
use App\Http\Resources\EndorsementCollection;
use App\Actions\Endorsement\CreateEndorsementAction;
use App\Actions\Endorsement\UpdateEndorsementAction;
use App\Actions\Endorsement\DeleteEndorsementAction;
use App\Actions\Endorsement\GetEndorsementsAction;
use App\Actions\Endorsement\GetEmployeeEndorsementsAction;
use App\Actions\Endorsement\GetEndorsementStatsAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EndorsementController extends Controller
{
    public function __construct(
        private CreateEndorsementAction $createEndorsementAction,
        private UpdateEndorsementAction $updateEndorsementAction,
        private DeleteEndorsementAction $deleteEndorsementAction,
        private GetEndorsementsAction $getEndorsementsAction,
        private GetEmployeeEndorsementsAction $getEmployeeEndorsementsAction,
        private GetEndorsementStatsAction $getEndorsementStatsAction
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'employee_id', 'skill_id', 'endorsed_by', 'search',
            'year', 'month', 'date_from', 'date_to', 'recent_only', 'per_page'
        ]);
        $endorsements = $this->getEndorsementsAction->execute($filters);

        return new EndorsementCollection($endorsements);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEndorsementRequest $request)
    {
        try {
            $endorsement = $this->createEndorsementAction->execute($request->validated());
            
            return new EndorsementResource($endorsement);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Endorsement $endorsement)
    {
        $endorsement->load(['employee', 'endorsedBy', 'skill']);
        return new EndorsementResource($endorsement);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEndorsementRequest $request, Endorsement $endorsement)
    {
        try {
            $endorsement = $this->updateEndorsementAction->execute($endorsement, $request->validated());
            
            return new EndorsementResource($endorsement);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Endorsement $endorsement)
    {
        $this->deleteEndorsementAction->execute($endorsement);
        return response()->json(['message' => 'Endorsement deleted successfully']);
    }

    public function getByEmployee(int $employeeId)
    {
        $endorsements = $this->getEmployeeEndorsementsAction->execute($employeeId);
        
        return EndorsementResource::collection($endorsements);
    }

    public function getGivenByEmployee(int $employeeId)
    {
        $endorsements = Endorsement::where('endorsed_by', $employeeId)
                                  ->with(['employee', 'endorsedBy', 'skill'])
                                  ->orderBy('endorsement_date', 'desc')
                                  ->get();
        
        return EndorsementResource::collection($endorsements);
    }

    public function getBySkill(int $skillId)
    {
        $endorsements = Endorsement::where('skill_id', $skillId)
                                  ->with(['employee', 'endorsedBy', 'skill'])
                                  ->orderBy('endorsement_date', 'desc')
                                  ->get();
        
        return EndorsementResource::collection($endorsements);
    }

    public function getRecentEndorsements(Request $request)
    {
        $months = $request->get('months', 3);
        
        $endorsements = Endorsement::where('endorsement_date', '>=', now()->subMonths($months))
                                  ->with(['employee', 'endorsedBy', 'skill'])
                                  ->orderBy('endorsement_date', 'desc')
                                  ->get();
        
        return EndorsementResource::collection($endorsements);
    }

    public function getTopEndorsedEmployees(Request $request)
    {
        $limit = $request->get('limit', 10);
        
        $topEndorsed = Endorsement::selectRaw('employee_id, COUNT(*) as endorsements_count')
                                 ->with('employee')
                                 ->groupBy('employee_id')
                                 ->orderBy('endorsements_count', 'desc')
                                 ->limit($limit)
                                 ->get();
        
        return response()->json(['top_endorsed_employees' => $topEndorsed]);
    }

    public function getTopEndorsers(Request $request)
    {
        $limit = $request->get('limit', 10);
        
        $topEndorsers = Endorsement::selectRaw('endorsed_by, COUNT(*) as given_endorsements_count')
                                  ->with('endorsedBy')
                                  ->groupBy('endorsed_by')
                                  ->orderBy('given_endorsements_count', 'desc')
                                  ->limit($limit)
                                  ->get();
        
        return response()->json(['top_endorsers' => $topEndorsers]);
    }

    public function getMostEndorsedSkills(Request $request)
    {
        $limit = $request->get('limit', 10);
        
        $mostEndorsedSkills = Endorsement::selectRaw('skill_id, COUNT(*) as endorsements_count')
                                        ->with('skill')
                                        ->groupBy('skill_id')
                                        ->orderBy('endorsements_count', 'desc')
                                        ->limit($limit)
                                        ->get();
        
        return response()->json(['most_endorsed_skills' => $mostEndorsedSkills]);
    }

    public function getStats()
    {
        $stats = $this->getEndorsementStatsAction->execute();
        
        return response()->json(['stats' => $stats]);
    }

    public function getEndorsementYears()
    {
        $years = Endorsement::selectRaw('DISTINCT YEAR(endorsement_date) as year')
                           ->whereNotNull('endorsement_date')
                           ->orderBy('year', 'desc')
                           ->pluck('year');
        
        return response()->json(['endorsement_years' => $years]);
    }

    public function getByYear(int $year)
    {
        $endorsements = Endorsement::whereYear('endorsement_date', $year)
                                  ->with(['employee', 'endorsedBy', 'skill'])
                                  ->orderBy('endorsement_date', 'desc')
                                  ->get();
        
        return EndorsementResource::collection($endorsements);
    }
}
