<?php
namespace App\Services;

use App\Models\Agency;
use App\Models\Project;
use App\Models\TaskBoard;
use App\Models\TaskColumn;
use Illuminate\Support\Str;

class ProjectService
{
    public function create(Agency $agency, array $data): Project
    {
        $data['agency_id'] = $agency->id;
        $data['slug']      = Str::slug($data['name']).'-'.Str::random(4);
        $data['created_by'] = auth()->id();

        $project = Project::create($data);

        // Create default Kanban board
        $board = TaskBoard::create(['project_id' => $project->id, 'name' => 'الإدارة الرئيسية']);

        $columns = [
            ['name' => 'للتنفيذ',   'color' => '#94a3b8', 'sort_order' => 1, 'is_done_column' => false],
            ['name' => 'قيد العمل', 'color' => '#3b82f6', 'sort_order' => 2, 'is_done_column' => false],
            ['name' => 'مراجعة',    'color' => '#f59e0b', 'sort_order' => 3, 'is_done_column' => false],
            ['name' => 'مكتمل',     'color' => '#22c55e', 'sort_order' => 4, 'is_done_column' => true],
        ];
        foreach ($columns as $col) {
            TaskColumn::create(array_merge($col, ['task_board_id' => $board->id]));
        }

        // Add creator as project manager
        $project->members()->attach(auth()->id(), ['role' => 'manager']);

        return $project;
    }
}
