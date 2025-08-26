<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Http\Requests\StoreCertificationRequest;
use App\Http\Requests\UpdateCertificationRequest;
use App\Http\Resources\CertificationResource;
use App\Http\Resources\CertificationCollection;
use App\Actions\Certification\CreateCertificationAction;
use App\Actions\Certification\UpdateCertificationAction;
use App\Actions\Certification\DeleteCertificationAction;
use App\Actions\Certification\GetCertificationsAction;
use App\Actions\Certification\GetEmployeeCertificationsAction;
use App\Actions\Certification\GetExpiringCertificationsAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CertificationController extends Controller
{
    public function __construct(
        private CreateCertificationAction $createCertificationAction,
        private UpdateCertificationAction $updateCertificationAction,
        private DeleteCertificationAction $deleteCertificationAction,
        private GetCertificationsAction $getCertificationsAction,
        private GetEmployeeCertificationsAction $getEmployeeCertificationsAction,
        private GetExpiringCertificationsAction $getExpiringCertificationsAction
    ) {
        $this->middleware('permission:view certifications')->only(['index', 'show', 'getByEmployee', 'getExpiring', 'getExpired', 'getStats', 'getOrganizations', 'getCertificationYears']);
        $this->middleware('permission:create certifications')->only('store');
        $this->middleware('permission:edit certifications')->only('update');
        $this->middleware('permission:delete certifications')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'employee_id', 'certification_name', 'issuing_organization', 
            'search', 'status', 'year', 'per_page'
        ]);
        $certifications = $this->getCertificationsAction->execute($filters);

        return new CertificationCollection($certifications);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCertificationRequest $request)
    {
        $certification = $this->createCertificationAction->execute($request->validated());
        
        return new CertificationResource($certification);
    }

    /**
     * Display the specified resource.
     */
    public function show(Certification $certification)
    {
        $certification->load('employee');
        return new CertificationResource($certification);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCertificationRequest $request, Certification $certification)
    {
        $certification = $this->updateCertificationAction->execute($certification, $request->validated());
        
        return new CertificationResource($certification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Certification $certification)
    {
        $this->deleteCertificationAction->execute($certification);
        return response()->json(['message' => 'Certification deleted successfully']);
    }

    public function getByEmployee(int $employeeId)
    {
        $certifications = $this->getEmployeeCertificationsAction->execute($employeeId);
        
        return CertificationResource::collection($certifications);
    }

    public function getExpiring(Request $request)
    {
        $days = $request->get('days', 30);
        $certifications = $this->getExpiringCertificationsAction->execute($days);
        
        return CertificationResource::collection($certifications);
    }

    public function getExpired()
    {
        $certifications = Certification::where('expiry_date', '<', now())
                                     ->with('employee')
                                     ->orderBy('expiry_date', 'desc')
                                     ->get();
        
        return CertificationResource::collection($certifications);
    }

    public function getStats()
    {
        $stats = [
            'total_certifications' => Certification::count(),
            'expired_certifications' => Certification::where('expiry_date', '<', now())->count(),
            'expiring_soon' => Certification::where('expiry_date', '>', now())
                                          ->where('expiry_date', '<=', now()->addDays(30))
                                          ->count(),
            'no_expiry' => Certification::whereNull('expiry_date')->count(),
            'certifications_this_year' => Certification::whereYear('issue_date', now()->year)->count(),
            'top_organizations' => Certification::selectRaw('issuing_organization, COUNT(*) as count')
                                              ->whereNotNull('issuing_organization')
                                              ->groupBy('issuing_organization')
                                              ->orderBy('count', 'desc')
                                              ->limit(10)
                                              ->get(),
        ];
        
        return response()->json(['stats' => $stats]);
    }

    public function getOrganizations()
    {
        $organizations = Certification::whereNotNull('issuing_organization')
                                     ->distinct()
                                     ->pluck('issuing_organization')
                                     ->sort()
                                     ->values();
        
        return response()->json(['organizations' => $organizations]);
    }

    public function getCertificationYears()
    {
        $years = Certification::selectRaw('DISTINCT YEAR(issue_date) as year')
                             ->whereNotNull('issue_date')
                             ->orderBy('year', 'desc')
                             ->pluck('year');
        
        return response()->json(['years' => $years]);
    }
}
