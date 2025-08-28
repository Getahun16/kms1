<?php

namespace App\Actions\Skill;

use App\Models\Skill;

class GetSkillsIndexAction
{
    public function getIndexData($request)
    {
        $skills = Skill::query();

        if ($search = $request->input('search')) {
            $skills->where('skill_name', 'like', "%{$search}%");
        }

        $result = $skills->get();

        return [
            'success' => true,
            'skills' => $result,
        ];
    }
}
