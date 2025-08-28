<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Actions\Certification\CreateCertificationAction;
use App\Actions\Certification\StoreCertificationAction;
use App\Actions\Certification\ShowCertificationAction;
use App\Actions\Certification\EditCertificationAction;
use App\Actions\Certification\UpdateCertificationAction;
use App\Actions\Certification\DestroyCertificationAction;
use App\Actions\Certification\BulkDestroyCertificationAction;
use App\Actions\Certification\GetCertificationsIndexAction;
use App\Http\Requests\StoreCertificationRequest;
use App\Http\Requests\UpdateCertificationRequest;
use App\Http\Resources\CertificationCollection;
use Illuminate\Routing\Controller;

class CertificationController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, GetCertificationsIndexAction $getCertificationsIndexAction)
    {
        $data = $getCertificationsIndexAction->getIndexData($request);
        if (!$data['success']) {
            return Inertia::render('Certifications/Index', [
                'certifications' => new CertificationCollection(collect()),
                'error' => $data['error'],
            ]);
        }
        return Inertia::render('Certifications/Index', [
            'certifications' => new CertificationCollection($data['certifications']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCertificationRequest $request, StoreCertificationAction $action)
    {
        $result = $action->execute($request->validated());
        if ($result['success']) {
            return redirect()->route('certifications.index')
                ->with('success', $result['message']);
        }
        return redirect()->back()
            ->withInput()
            ->with('error', $result['message']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, ShowCertificationAction $action)
    {
        $data = $action->execute($id);
        if (!$data['success']) {
            return redirect()->route('certifications.index')
                ->with('error', $data['message']);
        }
        return Inertia::render('Certifications/Show', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCertificationRequest $request, string $id, UpdateCertificationAction $action)
    {
        $result = $action->execute($id, $request->validated());
        if ($result['success']) {
            return redirect()->route('certifications.index')
                ->with('success', $result['message']);
        }
        return redirect()->back()
            ->withInput()
            ->with('error', $result['message']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, DestroyCertificationAction $action)
    {
        $result = $action->execute($id);
        return redirect()->route('certifications.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function bulkDestroy(Request $request, BulkDestroyCertificationAction $action)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:certifications,id',
        ]);
        $result = $action->execute($request->input('ids'));
        return redirect()->route('certifications.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }
}
