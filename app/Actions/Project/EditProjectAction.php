<?php

namespace App\Actions\Project;

use App\Models\Project;

class EditProjectAction
{
    public function execute(string $id)
    {
        $project = Project::find($id);
        if (!$project) {
            return ['success' => false, 'message' => 'Project not found.'];
        }
        return ['success' => true, 'project' => $project];
    }
}
