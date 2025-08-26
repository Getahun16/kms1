<?php

namespace App\Actions\Project;

use App\Models\Project;

class CreateProjectAction
{
    public function execute(array $data): Project
    {
        $project = Project::create($data);
        
        $project->load('employee');
        
        return $project;
    }
}
