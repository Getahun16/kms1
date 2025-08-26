<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeResource;
use App\Http\Resources\EmployeeCollection;
use App\Actions\Employee\CreateEmployeeAction;
use App\Actions\Employee\UpdateEmployeeAction;
use App\Actions\Employee\DeleteEmployeeAction;
use App\Actions\Employee\GetEmployeesAction;
use App\Actions\Employee\GetDepartmentsAction;
use App\Actions\Employee\GetAvailableForSharingAction;
use App\Actions\Employee\ToggleSharingAvailabilityAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EmployeeController extends Controller
{
    public function __construct(
        private CreateEmployeeAction $createEmployeeAction,
        private UpdateEmployeeAction $updateEmployeeAction,
        private DeleteEmployeeAction $deleteEmployeeAction,
        private GetEmployeesAction $getEmployeesAction,
        private GetDepartmentsAction $getDepartmentsAction,
        private GetAvailableForSharingAction $getAvailableForSharingAction,
        private ToggleSharingAvailabilityAction $toggleSharingAvailabilityAction
    ) {
        $this->middleware('permission:view employees')->only(['index', 'show']);
        $this->middleware('permission:create employees')->only('store');
        $this->middleware('permission:edit employees')->only('update');
        $this->middleware('permission:delete employees')->only('destroy');
        $this->middleware('permission:manage employee profiles')->only(['toggleSharingAvailability']);
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'department', 'per_page']);
        $employees = $this->getEmployeesAction->execute($filters);

        return new EmployeeCollection($employees);
    }

    public function store(StoreEmployeeRequest $request)
    {
        $employee = $this->createEmployeeAction->execute($request->validated());
        
        return new EmployeeResource($employee);
    }

    public function show(Employee $employee)
    {
        $employee->load([
            'experiences', 'projects', 'skills', 
            'achievements', 'certifications', 
            'education', 'knowledgeSharing'
        ]);
        return new EmployeeResource($employee);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $employee = $this->updateEmployeeAction->execute($employee, $request->validated());
        
        return new EmployeeResource($employee);
    }

    public function destroy(Employee $employee)
    {
        $this->deleteEmployeeAction->execute($employee);
        return response()->json(['message' => 'Employee deleted successfully']);
    }

    public function getDepartments()
    {
        $departments = $this->getDepartmentsAction->execute();
        
        return response()->json(['departments' => $departments]);
    }

    public function getAvailableForSharing()
    {
        $employees = $this->getAvailableForSharingAction->execute();
        
        return EmployeeResource::collection($employees);
    }

    public function toggleSharingAvailability(Employee $employee)
    {
        $employee = $this->toggleSharingAvailabilityAction->execute($employee);
        
        return new EmployeeResource($employee);
    }
}

