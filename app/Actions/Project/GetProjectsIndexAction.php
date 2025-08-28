<?php

namespace App\Actions\Project;

use App\Models\Project;

class GetProjectsIndexAction
{
    public function getIndexData($request)
    {
        $projects = Project::query();

        if ($search = $request->input('search')) {
            $projects->where('project_name', 'like', "%{$search}%");
        }

        $result = $projects->get();

        return [
            'success' => true,
            'projects' => $result,
        ];
    }
}
