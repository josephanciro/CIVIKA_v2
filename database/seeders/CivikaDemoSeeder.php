<?php

namespace Database\Seeders;

use App\Models\Phase;
use App\Models\Project;
use App\Models\ProjectFile;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CivikaDemoSeeder extends Seeder
{
    /**
     * Add realistic, repeatable sample data for a fresh Civika installation.
     * Existing demo rows are preserved when this seeder is run again.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $manager = User::where('email', 'manager@gmail.com')->firstOrFail();
        $teamUser = User::where('email', 'user@gmail.com')->firstOrFail();
        $today = now()->startOfDay();

        $definitions = [
            'drainage' => [
                'project' => [
                    'user_id' => $manager->id,
                    'name' => 'Matina Crossing Drainage Rehabilitation',
                    'description' => 'Rehabilitate drainage sections to improve stormwater flow and reduce localized flooding.',
                    'scope' => "Survey and clear existing drainage.\nRepair damaged concrete channels.\nInspect outfalls and document completed work.",
                    'category' => 'Drainage',
                    'location' => 'Matina Crossing, Davao City',
                    'status' => 'In Progress',
                    'start_date' => $today->copy()->subDays(21)->toDateString(),
                    'due_date' => $today->copy()->addDays(45)->toDateString(),
                    'approved_budget' => 4850000.00,
                    'completion_percentage' => 42,
                    'latitude' => 7.0659000,
                    'longitude' => 125.5995000,
                ],
                'members' => [$teamUser->id],
                'phases' => [
                    ['name' => 'Site Survey', 'description' => 'Confirm drainage alignment and document existing conditions.', 'start_offset' => -21, 'due_offset' => -10],
                    ['name' => 'Drainage Works', 'description' => 'Clear, repair, and rehabilitate the drainage channel.', 'start_offset' => -9, 'due_offset' => 30],
                    ['name' => 'Inspection and Turnover', 'description' => 'Inspect the completed works and prepare turnover records.', 'start_offset' => 31, 'due_offset' => 45],
                ],
                'tasks' => [
                    ['name' => 'Record existing drainage conditions', 'phase' => 0, 'assigned_to' => $teamUser->id, 'status' => 'completed', 'start_offset' => -21, 'due_offset' => -16],
                    ['name' => 'Clear drainage channel section A', 'phase' => 1, 'assigned_to' => $teamUser->id, 'status' => 'pending', 'start_offset' => -7, 'due_offset' => 12],
                    ['name' => 'Repair concrete lining', 'phase' => 1, 'assigned_to' => $manager->id, 'status' => 'planned', 'start_offset' => 13, 'due_offset' => 30],
                    ['name' => 'Complete final inspection checklist', 'phase' => 2, 'assigned_to' => $teamUser->id, 'status' => 'planned', 'start_offset' => 31, 'due_offset' => 40],
                ],
                'document' => "DEMO PROJECT FILE\n\nProject: Matina Crossing Drainage Rehabilitation\nDocument: Initial site monitoring note\n\nThis sample file demonstrates project-level document storage. Replace it with a verified site report before operational use.\n",
            ],
            'road' => [
                'project' => [
                    'user_id' => $admin->id,
                    'name' => 'Buhangin Local Access Road Improvement',
                    'description' => 'Improve road surface and drainage along a local access route serving nearby residents.',
                    'scope' => "Prepare and grade the road surface.\nInstall localized drainage improvements.\nComplete safety inspection and handover.",
                    'category' => 'Road',
                    'location' => 'Buhangin, Davao City',
                    'status' => 'Planned',
                    'start_date' => $today->copy()->addDays(14)->toDateString(),
                    'due_date' => $today->copy()->addDays(120)->toDateString(),
                    'approved_budget' => 12750000.00,
                    'completion_percentage' => 0,
                    'latitude' => 7.1136000,
                    'longitude' => 125.6372000,
                ],
                'members' => [$manager->id, $teamUser->id],
                'phases' => [
                    ['name' => 'Pre-Construction', 'description' => 'Confirm the route, quantities, and site readiness.', 'start_offset' => 14, 'due_offset' => 35],
                    ['name' => 'Road and Drainage Works', 'description' => 'Carry out the planned road and drainage improvements.', 'start_offset' => 36, 'due_offset' => 100],
                    ['name' => 'Quality Check and Handover', 'description' => 'Review the finished route and prepare handover documents.', 'start_offset' => 101, 'due_offset' => 120],
                ],
                'tasks' => [
                    ['name' => 'Verify route measurements', 'phase' => 0, 'assigned_to' => $manager->id, 'status' => 'planned', 'start_offset' => 14, 'due_offset' => 24],
                    ['name' => 'Prepare work and traffic plan', 'phase' => 0, 'assigned_to' => $teamUser->id, 'status' => 'planned', 'start_offset' => 25, 'due_offset' => 35],
                    ['name' => 'Complete road surface works', 'phase' => 1, 'assigned_to' => $teamUser->id, 'status' => 'planned', 'start_offset' => 36, 'due_offset' => 85],
                    ['name' => 'Submit handover checklist', 'phase' => 2, 'assigned_to' => $manager->id, 'status' => 'planned', 'start_offset' => 101, 'due_offset' => 115],
                ],
                'document' => "DEMO PROJECT FILE\n\nProject: Buhangin Local Access Road Improvement\nDocument: Planning note\n\nThis sample file demonstrates project-level document storage. Replace it with an approved work plan before operational use.\n",
            ],
            'water' => [
                'project' => [
                    'user_id' => $manager->id,
                    'name' => 'Toril Community Water System Upgrade',
                    'description' => 'Upgrade local water distribution equipment and verify service after commissioning.',
                    'scope' => "Inspect existing equipment.\nReplace priority distribution components.\nTest the system and record turnover results.",
                    'category' => 'Water System',
                    'location' => 'Toril, Davao City',
                    'status' => 'Completed',
                    'start_date' => $today->copy()->subDays(110)->toDateString(),
                    'due_date' => $today->copy()->subDays(12)->toDateString(),
                    'approved_budget' => 3620000.00,
                    'completion_percentage' => 100,
                    'latitude' => 7.0178000,
                    'longitude' => 125.5011000,
                ],
                'members' => [$teamUser->id],
                'phases' => [
                    ['name' => 'Assessment', 'description' => 'Inspect current equipment and identify priority needs.', 'start_offset' => -110, 'due_offset' => -85],
                    ['name' => 'System Upgrade', 'description' => 'Install replacement equipment and complete upgrades.', 'start_offset' => -84, 'due_offset' => -30],
                    ['name' => 'Testing and Turnover', 'description' => 'Test water service and record turnover results.', 'start_offset' => -29, 'due_offset' => -12],
                ],
                'tasks' => [
                    ['name' => 'Inspect existing distribution equipment', 'phase' => 0, 'assigned_to' => $teamUser->id, 'status' => 'completed', 'start_offset' => -110, 'due_offset' => -98],
                    ['name' => 'Install upgraded distribution components', 'phase' => 1, 'assigned_to' => $manager->id, 'status' => 'completed', 'start_offset' => -84, 'due_offset' => -40],
                    ['name' => 'Record commissioning results', 'phase' => 2, 'assigned_to' => $teamUser->id, 'status' => 'completed', 'start_offset' => -29, 'due_offset' => -12],
                ],
                'document' => "DEMO PROJECT FILE\n\nProject: Toril Community Water System Upgrade\nDocument: Sample commissioning summary\n\nThis sample file demonstrates project-level document storage. Replace it with verified test and turnover records before operational use.\n",
            ],
        ];

        foreach ($definitions as $key => $definition) {
            $project = Project::firstOrCreate(
                ['user_id' => $definition['project']['user_id'], 'name' => $definition['project']['name']],
                $definition['project']
            );

            $project->members()->syncWithoutDetaching($definition['members']);

            $phases = [];
            foreach ($definition['phases'] as $index => $phaseData) {
                $phase = Phase::firstOrCreate(
                    ['project_id' => $project->id, 'name' => $phaseData['name']],
                    [
                        'description' => $phaseData['description'],
                        'start_date' => $today->copy()->addDays($phaseData['start_offset'])->toDateString(),
                        'due_date' => $today->copy()->addDays($phaseData['due_offset'])->toDateString(),
                        'sort_order' => $index + 1,
                    ]
                );
                $phases[] = $phase;
            }

            foreach ($definition['tasks'] as $taskData) {
                Task::firstOrCreate(
                    ['project_id' => $project->id, 'name' => $taskData['name']],
                    [
                        'phase_id' => $phases[$taskData['phase']]->id,
                        'assigned_to' => $taskData['assigned_to'],
                        'description' => 'Seeded example task. Update details and evidence for your project.',
                        'status' => $taskData['status'],
                        'start_date' => $today->copy()->addDays($taskData['start_offset'])->toDateString(),
                        'due_date' => $today->copy()->addDays($taskData['due_offset'])->toDateString(),
                        'completed_at' => $taskData['status'] === 'completed'
                            ? $today->copy()->addDays($taskData['due_offset'])->toDateString()
                            : null,
                    ]
                );
            }

            $relativePath = "project-files/demo-{$key}-monitoring-note.txt";
            if (! Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->put($relativePath, $definition['document']);
            }

            ProjectFile::firstOrCreate(
                ['project_id' => $project->id, 'original_name' => "{$project->name} - Monitoring Note.txt"],
                [
                    'user_id' => $definition['project']['user_id'],
                    'path' => $relativePath,
                    'mime_type' => 'text/plain',
                    'size' => strlen($definition['document']),
                ]
            );
        }
    }
}
