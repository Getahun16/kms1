<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeSharing;
use App\Http\Requests\StoreKnowledgeSharingRequest;
use App\Http\Requests\UpdateKnowledgeSharingRequest;
use App\Http\Resources\KnowledgeSharingResource;
use App\Http\Resources\KnowledgeSharingCollection;
use App\Actions\KnowledgeSharing\CreateKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\UpdateKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\DeleteKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\GetKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\GetEmployeeKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\GetKnowledgeSharingStatsAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class KnowledgeSharingController extends Controller
{
    public function __construct(
        private CreateKnowledgeSharingAction $createKnowledgeSharingAction,
        private UpdateKnowledgeSharingAction $updateKnowledgeSharingAction,
        private DeleteKnowledgeSharingAction $deleteKnowledgeSharingAction,
        private GetKnowledgeSharingAction $getKnowledgeSharingAction,
        private GetEmployeeKnowledgeSharingAction $getEmployeeKnowledgeSharingAction,
        private GetKnowledgeSharingStatsAction $getKnowledgeSharingStatsAction
    ) {
        $this->middleware('permission:view knowledge sharing')->only(['index', 'show', 'getByEmployee', 'getRecentShares', 'getByDocumentType', 'getWithLinks', 'getTopContributors', 'getStats', 'getDocumentTypes', 'getSharingYears', 'getByYear']);
        $this->middleware('permission:create knowledge sharing')->only('store');
        $this->middleware('permission:edit knowledge sharing')->only('update');
        $this->middleware('permission:delete knowledge sharing')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'employee_id', 'document_title', 'document_type', 'search',
            'year', 'month', 'date_from', 'date_to', 'has_link', 
            'no_link', 'recent_only', 'document_category', 'per_page'
        ]);
        $knowledgeSharing = $this->getKnowledgeSharingAction->execute($filters);

        return new KnowledgeSharingCollection($knowledgeSharing);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKnowledgeSharingRequest $request)
    {
        $knowledgeSharing = $this->createKnowledgeSharingAction->execute($request->validated());
        
        return new KnowledgeSharingResource($knowledgeSharing);
    }

    /**
     * Display the specified resource.
     */
    public function show(KnowledgeSharing $knowledgeSharing)
    {
        $knowledgeSharing->load('employee');
        return new KnowledgeSharingResource($knowledgeSharing);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKnowledgeSharingRequest $request, KnowledgeSharing $knowledgeSharing)
    {
        $knowledgeSharing = $this->updateKnowledgeSharingAction->execute($knowledgeSharing, $request->validated());
        
        return new KnowledgeSharingResource($knowledgeSharing);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KnowledgeSharing $knowledgeSharing)
    {
        $this->deleteKnowledgeSharingAction->execute($knowledgeSharing);
        return response()->json(['message' => 'Knowledge sharing record deleted successfully']);
    }

    public function getByEmployee(int $employeeId)
    {
        $knowledgeSharing = $this->getEmployeeKnowledgeSharingAction->execute($employeeId);
        
        return KnowledgeSharingResource::collection($knowledgeSharing);
    }

    public function getRecentShares(Request $request)
    {
        $months = $request->get('months', 3);
        
        $knowledgeSharing = KnowledgeSharing::where('date_shared', '>=', now()->subMonths($months))
                                           ->with('employee')
                                           ->orderBy('date_shared', 'desc')
                                           ->get();
        
        return KnowledgeSharingResource::collection($knowledgeSharing);
    }

    public function getByDocumentType(string $type)
    {
        $knowledgeSharing = KnowledgeSharing::where('document_type', 'like', "%{$type}%")
                                           ->with('employee')
                                           ->orderBy('date_shared', 'desc')
                                           ->get();
        
        return KnowledgeSharingResource::collection($knowledgeSharing);
    }

    public function getWithLinks()
    {
        $knowledgeSharing = KnowledgeSharing::whereNotNull('link')
                                           ->with('employee')
                                           ->orderBy('date_shared', 'desc')
                                           ->get();
        
        return KnowledgeSharingResource::collection($knowledgeSharing);
    }

    public function getTopContributors(Request $request)
    {
        $limit = $request->get('limit', 10);
        
        $contributors = KnowledgeSharing::selectRaw('employee_id, COUNT(*) as documents_count')
                                       ->with('employee')
                                       ->groupBy('employee_id')
                                       ->orderBy('documents_count', 'desc')
                                       ->limit($limit)
                                       ->get();
        
        return response()->json(['top_contributors' => $contributors]);
    }

    public function getStats()
    {
        $stats = $this->getKnowledgeSharingStatsAction->execute();
        
        return response()->json(['stats' => $stats]);
    }

    public function getDocumentTypes()
    {
        $types = KnowledgeSharing::distinct()
                                ->whereNotNull('document_type')
                                ->pluck('document_type')
                                ->sort()
                                ->values();
        
        return response()->json(['document_types' => $types]);
    }

    public function getSharingYears()
    {
        $years = KnowledgeSharing::selectRaw('DISTINCT YEAR(date_shared) as year')
                                ->whereNotNull('date_shared')
                                ->orderBy('year', 'desc')
                                ->pluck('year');
        
        return response()->json(['sharing_years' => $years]);
    }

    public function getByYear(int $year)
    {
        $knowledgeSharing = KnowledgeSharing::whereYear('date_shared', $year)
                                           ->with('employee')
                                           ->orderBy('date_shared', 'desc')
                                           ->get();
        
        return KnowledgeSharingResource::collection($knowledgeSharing);
    }
}
