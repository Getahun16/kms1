<?php

namespace App\Actions\Employee;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\HasDynamicDataTable;

class GetEmployeesIndexAction
{
    use HasDynamicDataTable;

    public function all()
    {
        $query = Employee::with(['experiences', 'projects', 'skills', 'achievements', 'certifications', 'education', 'knowledgeSharing']);
        return $query->orderBy('first_name', 'asc')->get();
    }

    public function paginated(Request $request)
    {
        $query = Employee::with(['experiences', 'projects', 'skills', 'achievements', 'certifications', 'education', 'knowledgeSharing']);
        $model = new Employee();
        return $this->buildPaginatedQuery($query, $request, $model);
    }

    public function search(string $searchTerm, int $limit = 10, ?array $searchableColumns = null)
    {
        $model = new Employee();
        if ($searchableColumns === null) {
            $fillableColumns = $model->getFillable();
            $searchableColumns = array_filter($fillableColumns, function ($column) {
                return in_array($column, ['first_name', 'last_name', 'email', 'position', 'department']);
            });
            $searchableColumns = !empty($searchableColumns) ? $searchableColumns : ['first_name', 'last_name'];
        }
        $validatedColumns = $this->validateColumns($searchableColumns, $model);
        return Employee::where(function ($query) use ($searchTerm, $validatedColumns) {
            foreach ($validatedColumns as $column) {
                $query->orWhere($column, 'like', "%{$searchTerm}%");
            }
        })->limit($limit)->get();
    }

    public function active()
    {
        return Employee::orderBy('first_name', 'asc')->get();
    }

    protected function validateColumns(array $columns, $model)
    {
        $fillable = $model->getFillable();
        return array_values(array_intersect($columns, $fillable));
    }

    public function getIndexData(Request $request): array
    {
        try {
            $employees = $this->paginated($request);
            return [
                'success' => true,
                'employees' => $employees,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'employees' => collect(),
            ];
        }
    }
}
