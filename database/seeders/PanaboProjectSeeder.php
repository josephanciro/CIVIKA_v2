<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class PanaboProjectSeeder extends Seeder
{
    /** Seed sourced Panabo City public works records and related tracking tasks. */
    public function run(): void
    {
        $kent = User::where('email', 'Kent@gmail.com')->firstOrFail();

        $projects = [
            [
                'name' => '25LJ0016 - Flood Control Structure along Lasang River Upstream of Little Panay Bridge',
                'description' => 'The GPPB Contractor Performance Evaluation System evaluation dated 11 June 2025 recorded this DPWH contract as On-Going.',
                'category' => 'Flood Control',
                'location' => 'Lasang River upstream of Little Panay Bridge, Panabo City, Davao del Norte',
                'status' => 'In Progress',
                'approved_budget' => 96499912.00,
                'completion_percentage' => 0,
                'tasks' => [
                    ['name' => 'Record the CPES contract status and amount', 'description' => 'Enter the reported contract status and amount from the GPPB CPES evaluation dated 11 June 2025.', 'status' => 'completed'],
                    ['name' => 'Check for a subsequent DPWH status update', 'description' => 'Review a newer DPWH or GPPB record before updating the reported project status.', 'status' => 'planned'],
                    ['name' => 'Attach a verified site progress update', 'description' => 'Add a site progress report when an official or field-verified update is available.', 'status' => 'planned'],
                ],
            ],
            [
                'name' => '250049 - Multi-Purpose Covered Court, Purok Humayan, Barangay Datu Abdul Dadia',
                'description' => 'The GPPB Contractor Performance Evaluation System evaluation dated 11 June 2025 recorded this DPWH contract as On-Going.',
                'category' => 'Building',
                'location' => 'Purok Humayan, Barangay Datu Abdul Dadia, Panabo City, Davao del Norte',
                'status' => 'In Progress',
                'approved_budget' => 6924964.00,
                'completion_percentage' => 0,
                'tasks' => [
                    ['name' => 'Record the CPES contract status and amount', 'description' => 'Enter the reported contract status and amount from the GPPB CPES evaluation dated 11 June 2025.', 'status' => 'completed'],
                    ['name' => 'Check for a subsequent DPWH status update', 'description' => 'Review a newer DPWH or GPPB record before updating the reported project status.', 'status' => 'planned'],
                    ['name' => 'Attach a verified site progress update', 'description' => 'Add a site progress report when an official or field-verified update is available.', 'status' => 'planned'],
                ],
            ],
            [
                'name' => '24L00193 - Concrete Revetment at Lasang River',
                'description' => 'The GPPB Contractor Performance Evaluation System evaluation dated 25 June 2025 recorded this DPWH contract as Completed.',
                'category' => 'Flood Control',
                'location' => 'Lasang River, Panabo City, Davao del Norte',
                'status' => 'Completed',
                'approved_budget' => 48249996.91,
                'completion_percentage' => 100,
                'tasks' => [
                    ['name' => 'Record the CPES completion evaluation', 'description' => 'Enter the completion result reported in the GPPB CPES evaluation dated 25 June 2025.', 'status' => 'completed'],
                    ['name' => 'Check for final closeout documentation', 'description' => 'Confirm whether final closeout or handover documents are available in official records.', 'status' => 'planned'],
                ],
            ],
        ];

        foreach ($projects as $projectData) {
            $tasks = $projectData['tasks'];
            unset($projectData['tasks']);

            $project = Project::updateOrCreate(
                ['name' => $projectData['name']],
                array_merge($projectData, [
                    'user_id' => $kent->id,
                    'start_date' => null,
                    'due_date' => null,
                    'latitude' => null,
                    'longitude' => null,
                ])
            );

            foreach ($tasks as $taskData) {
                Task::updateOrCreate(
                    ['project_id' => $project->id, 'name' => $taskData['name']],
                    [
                        'user_id' => $kent->id,
                        'assigned_to' => $kent->id,
                        'phase_id' => null,
                        'description' => $taskData['description'],
                        'status' => $taskData['status'],
                        'start_date' => null,
                        'due_date' => null,
                        'completed_at' => $taskData['status'] === 'completed' ? now() : null,
                    ]
                );
            }
        }
    }
}
