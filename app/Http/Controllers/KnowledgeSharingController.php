<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Actions\KnowledgeSharing\CreateKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\StoreKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\ShowKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\EditKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\UpdateKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\DestroyKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\BulkDestroyKnowledgeSharingAction;
use App\Actions\KnowledgeSharing\GetKnowledgeSharingIndexAction;
use App\Http\Requests\StoreKnowledgeSharingRequest;
use App\Http\Requests\UpdateKnowledgeSharingRequest;
use App\Http\Resources\KnowledgeSharingCollection;
use Illuminate\Routing\Controller;

class KnowledgeSharingController extends Controller
{
    protected $getKnowledgeSharingAction;
    protected $bulkDestroyKnowledgeSharingAction;

    public function __construct(GetKnowledgeSharingIndexAction $getKnowledgeSharingAction, BulkDestroyKnowledgeSharingAction $bulkDestroyKnowledgeSharingAction)
    {
        $this->getKnowledgeSharingAction = $getKnowledgeSharingAction;
        $this->bulkDestroyKnowledgeSharingAction = $bulkDestroyKnowledgeSharingAction;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = $this->getKnowledgeSharingAction->getIndexData($request);
        if (!$data['success']) {
            return Inertia::render('KnowledgeSharing/Index', [
                'knowledgeSharing' => new KnowledgeSharingCollection(collect()),
                'error' => $data['error'],
            ]);
        }
        return Inertia::render('KnowledgeSharing/Index', [
            'knowledgeSharing' => new KnowledgeSharingCollection($data['knowledgeSharing']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKnowledgeSharingRequest $request)
    {
        $result = (new StoreKnowledgeSharingAction())->execute($request->validated());
        if ($result['success']) {
            return redirect()->route('knowledge-management.index')
                ->with('success', $result['message']);
        }
        return redirect()->back()
            ->withInput()
            ->with('error', $result['message']);
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id, ShowKnowledgeSharingAction $showKnowledgeSharingAction)
    {
        $data = $showKnowledgeSharingAction->execute($id);
        if (!$data['success']) {
            return redirect()->route('knowledge-management.index')
                ->with('error', $data['message']);
        }
        return Inertia::render('KnowledgeSharing/Show', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKnowledgeSharingRequest $request, string $id, UpdateKnowledgeSharingAction $updateKnowledgeSharingAction)
    {
        $result = $updateKnowledgeSharingAction->execute($id, $request->validated());
        if ($result['success']) {
            return redirect()->route('knowledge-management.index')
                ->with('success', $result['message']);
        }
        return redirect()->back()
            ->withInput()
            ->with('error', $result['message']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, DestroyKnowledgeSharingAction $destroyKnowledgeSharingAction)
    {
        $result = $destroyKnowledgeSharingAction->execute($id);
        return redirect()->route('knowledge-management.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function bulkDestroy(Request $request, BulkDestroyKnowledgeSharingAction $bulkDestroyKnowledgeSharingAction)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:knowledge_sharing,id',
        ]);
        $result = $this->bulkDestroyKnowledgeSharingAction->execute($request->input('ids'));
        return redirect()->route('knowledge-management.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }
}
