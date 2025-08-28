<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Actions\Employee\CreateEmployeeAction;
use App\Actions\Employee\StoreEmployeeAction;
use App\Actions\Employee\ShowEmployeeAction;
use App\Actions\Employee\EditEmployeeAction;
use App\Actions\Employee\UpdateEmployeeAction;
use App\Actions\Employee\DestroyEmployeeAction;
use App\Actions\Employee\BulkDestroyEmployeeAction;
use App\Actions\Employee\GetEmployeesIndexAction;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeCollection;
use Illuminate\Routing\Controller;

class EmployeeController extends Controller
{
    public function index(Request $request, GetEmployeesIndexAction $action)
    {
        $data = $action->getIndexData($request);
        if (!$data['success']) {
            return Inertia::render('Employees/Index', [
                'employees' => new EmployeeCollection(collect()),
                'error' => $data['error'],
            ]);
        }
        return Inertia::render('Employees/Index', [
            'employees' => new EmployeeCollection($data['employees']),
        ]);
    }

    public function create(CreateEmployeeAction $action)
    {
        $data = $action->execute();
        return Inertia::render('Employees/Create', $data);
    }

    public function store(StoreEmployeeRequest $request, StoreEmployeeAction $action)
    {
        $result = $action->execute($request->validated());
        if ($result['success']) {
            return redirect()->route('employees.index')
                ->with('success', $result['message']);
        }
        return redirect()->back()
            ->withInput()
            ->with('error', $result['message']);
    }

    public function show(string $id, ShowEmployeeAction $action)
    {
        $data = $action->execute($id);
        if (!$data['success']) {
            return redirect()->route('employees.index')
                ->with('error', $data['message']);
        }
        return Inertia::render('Employees/Show', $data);
    }

    public function edit(string $id, EditEmployeeAction $action)
    {
        $data = $action->execute($id);
        if (!$data['success']) {
            return redirect()->route('employees.index')
                ->with('error', $data['message']);
        }
        return Inertia::render('Employees/Edit', $data);
    }

    public function update(UpdateEmployeeRequest $request, string $id, UpdateEmployeeAction $action)
    {
        $result = $action->execute($id, $request->validated());
        if ($result['success']) {
            return redirect()->route('employees.index')
                ->with('success', $result['message']);
        }
        return redirect()->back()
            ->withInput()
            ->with('error', $result['message']);
    }

    public function destroy(string $id, DestroyEmployeeAction $action)
    {
        $result = $action->execute($id);
        return redirect()->route('employees.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function bulkDestroy(Request $request, BulkDestroyEmployeeAction $action)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:employees,id',
        ]);
        $result = $action->execute($request->input('ids'));
        return redirect()->route('employees.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }
}
