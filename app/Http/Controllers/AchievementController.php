<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Http\Requests\StoreAchievementRequest;
use App\Http\Requests\UpdateAchievementRequest;
use App\Http\Resources\AchievementResource;
use App\Http\Resources\AchievementCollection;
use App\Actions\Achievement\CreateAchievementAction;
use App\Actions\Achievement\UpdateAchievementAction;
use App\Actions\Achievement\DeleteAchievementAction;
use App\Actions\Achievement\GetAchievementsAction;
use App\Actions\Achievement\GetEmployeeAchievementsAction;
use App\Actions\Achievement\GetAchievementStatsAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AchievementController extends Controller
{
    public function __construct(
        private CreateAchievementAction $createAchievementAction,
        private UpdateAchievementAction $updateAchievementAction,
        private DeleteAchievementAction $deleteAchievementAction,
        private GetAchievementsAction $getAchievementsAction,
        private GetEmployeeAchievementsAction $getEmployeeAchievementsAction,
        private GetAchievementStatsAction $getAchievementStatsAction
    ) {
        $this->middleware('permission:view achievements')->only(['index', 'show', 'getByEmployee', 'getRecentAchievements', 'getAchievementsByYear', 'getTopAchievers', 'getStats', 'getAchievementYears']);
        $this->middleware('permission:create achievements')->only('store');
        $this->middleware('permission:edit achievements')->only('update');
        $this->middleware('permission:delete achievements')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'employee_id', 'title', 'search', 'year', 'month', 
            'date_from', 'date_to', 'recent_only', 'per_page'
        ]);
        $achievements = $this->getAchievementsAction->execute($filters);

        return new AchievementCollection($achievements);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAchievementRequest $request)
    {
        $achievement = $this->createAchievementAction->execute($request->validated());
        
        return new AchievementResource($achievement);
    }

    /**
     * Display the specified resource.
     */
    public function show(Achievement $achievement)
    {
        $achievement->load('employee');
        return new AchievementResource($achievement);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAchievementRequest $request, Achievement $achievement)
    {
        $achievement = $this->updateAchievementAction->execute($achievement, $request->validated());
        
        return new AchievementResource($achievement);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Achievement $achievement)
    {
        $this->deleteAchievementAction->execute($achievement);
        return response()->json(['message' => 'Achievement deleted successfully']);
    }

    public function getByEmployee(int $employeeId)
    {
        $achievements = $this->getEmployeeAchievementsAction->execute($employeeId);
        
        return AchievementResource::collection($achievements);
    }

    public function getRecentAchievements(Request $request)
    {
        $months = $request->get('months', 6);
        
        $achievements = Achievement::where('date_awarded', '>=', now()->subMonths($months))
                                  ->with('employee')
                                  ->orderBy('date_awarded', 'desc')
                                  ->get();
        
        return AchievementResource::collection($achievements);
    }

    public function getAchievementsByYear(int $year)
    {
        $achievements = Achievement::whereYear('date_awarded', $year)
                                  ->with('employee')
                                  ->orderBy('date_awarded', 'desc')
                                  ->get();
        
        return AchievementResource::collection($achievements);
    }

    public function getTopAchievers(Request $request)
    {
        $limit = $request->get('limit', 10);
        
        $topAchievers = Achievement::selectRaw('employee_id, COUNT(*) as achievements_count')
                                  ->with('employee')
                                  ->groupBy('employee_id')
                                  ->orderBy('achievements_count', 'desc')
                                  ->limit($limit)
                                  ->get();
        
        return response()->json(['top_achievers' => $topAchievers]);
    }

    public function getStats()
    {
        $stats = $this->getAchievementStatsAction->execute();
        
        return response()->json(['stats' => $stats]);
    }

    public function getAchievementYears()
    {
        $years = Achievement::selectRaw('DISTINCT YEAR(date_awarded) as year')
                           ->whereNotNull('date_awarded')
                           ->orderBy('year', 'desc')
                           ->pluck('year');
        
        return response()->json(['years' => $years]);
    }
}
