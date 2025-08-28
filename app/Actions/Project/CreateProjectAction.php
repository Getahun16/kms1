<?php

namespace App\Actions\Project;

use App\Models\Project;

class CreateProjectAction
{
    public function execute(array $data)
    {
        $project = Project::create($data);
        return [
            'success' => (bool)$project,
            'project' => $project,
            'message' => $project ? 'Project created successfully.' : 'Failed to create project.',
        ];
    }
}
