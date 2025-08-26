<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Http\Requests\StoreEducationRequest;
use App\Http\Requests\UpdateEducationRequest;
use App\Http\Resources\EducationResource;
use App\Http\Resources\EducationCollection;
use App\Actions\Education\CreateEducationAction;
use App\Actions\Education\UpdateEducationAction;
use App\Actions\Education\DeleteEducationAction;
use App\Actions\Education\GetEducationAction;
use App\Actions\Education\GetEmployeeEducationAction;
use App\Actions\Education\GetEducationStatsAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EducationController extends Controller
{
    public function __construct(
        private CreateEducationAction $createEducationAction,
        private UpdateEducationAction $updateEducationAction,
        private DeleteEducationAction $deleteEducationAction,
        private GetEducationAction $getEducationAction,
        private GetEmployeeEducationAction $getEmployeeEducationAction,
        private GetEducationStatsAction $getEducationStatsAction
    ) {
        $this->middleware('permission:view education')->only(['index', 'show', 'getByEmployee', 'getRecentGraduates', 'getByInstitution', 'getByEducationLevel', 'getStats', 'getInstitutions', 'getFieldsOfStudy', 'getGraduationYears']);
        $this->middleware('permission:create education')->only('store');
        $this->middleware('permission:edit education')->only('update');
        $this->middleware('permission:delete education')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'employee_id', 'degree', 'field_of_study', 'institution',
            'search', 'graduation_year', 'year_from', 'year_to', 
            'education_level', 'recent_graduates', 'per_page'
        ]);
        $education = $this->getEducationAction->execute($filters);

        return new EducationCollection($education);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEducationRequest $request)
    {
        $education = $this->createEducationAction->execute($request->validated());
        
        return new EducationResource($education);
    }

    /**
     * Display the specified resource.
     */
    public function show(Education $education)
    {
        $education->load('employee');
        return new EducationResource($education);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEducationRequest $request, Education $education)
    {
        $education = $this->updateEducationAction->execute($education, $request->validated());
        
        return new EducationResource($education);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Education $education)
    {
        $this->deleteEducationAction->execute($education);
        return response()->json(['message' => 'Education record deleted successfully']);
    }

    public function getByEmployee(int $employeeId)
    {
        $education = $this->getEmployeeEducationAction->execute($employeeId);
        
        return EducationResource::collection($education);
    }

    public function getRecentGraduates(Request $request)
    {
        $years = $request->get('years', 2);
        $currentYear = (int) date('Y');
        
        $education = Education::whereBetween('graduation_year', [$currentYear - $years, $currentYear])
                             ->with('employee')
                             ->orderBy('graduation_year', 'desc')
                             ->get();
        
        return EducationResource::collection($education);
    }

    public function getByInstitution(string $institution)
    {
        $education = Education::where('institution', 'like', "%{$institution}%")
                             ->with('employee')
                             ->orderBy('graduation_year', 'desc')
                             ->get();
        
        return EducationResource::collection($education);
    }

    public function getByEducationLevel(string $level)
    {
        $query = Education::with('employee');
        
        switch (strtolower($level)) {
            case 'doctorate':
                $query->where(function($q) {
                    $q->where('degree', 'like', '%phd%')
                      ->orWhere('degree', 'like', '%doctorate%');
                });
                break;
            case 'masters':
                $query->where(function($q) {
                    $q->where('degree', 'like', '%master%')
                      ->orWhere('degree', 'like', '%msc%')
                      ->orWhere('degree', 'like', '%mba%');
                });
                break;
            case 'bachelors':
                $query->where(function($q) {
                    $q->where('degree', 'like', '%bachelor%')
                      ->orWhere('degree', 'like', '%bsc%')
                      ->orWhere('degree', 'like', '%ba%');
                });
                break;
        }
        
        $education = $query->orderBy('graduation_year', 'desc')->get();
        
        return EducationResource::collection($education);
    }

    public function getStats()
    {
        $stats = $this->getEducationStatsAction->execute();
        
        return response()->json(['stats' => $stats]);
    }

    public function getInstitutions()
    {
        $institutions = Education::distinct()
                                ->whereNotNull('institution')
                                ->pluck('institution')
                                ->sort()
                                ->values();
        
        return response()->json(['institutions' => $institutions]);
    }

    public function getFieldsOfStudy()
    {
        $fields = Education::distinct()
                          ->whereNotNull('field_of_study')
                          ->pluck('field_of_study')
                          ->sort()
                          ->values();
        
        return response()->json(['fields_of_study' => $fields]);
    }

    public function getGraduationYears()
    {
        $years = Education::distinct()
                         ->whereNotNull('graduation_year')
                         ->pluck('graduation_year')
                         ->sort()
                         ->reverse()
                         ->values();
        
        return response()->json(['graduation_years' => $years]);
    }
}
