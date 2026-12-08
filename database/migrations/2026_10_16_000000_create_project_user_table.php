<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['project_id', 'user_id']);
        });

        // Keep access for people who already have tasks assigned to them
        $assignees = DB::table('tasks')
            ->join('projects', 'projects.id', '=', 'tasks.project_id')
            ->whereNotNull('tasks.assigned_to')
            ->whereColumn('tasks.assigned_to', '!=', 'projects.user_id')
            ->select('tasks.project_id', 'tasks.assigned_to as user_id')
            ->distinct()
            ->get();

        foreach ($assignees as $row) {
            DB::table('project_user')->insert([
                'project_id' => $row->project_id,
                'user_id' => $row->user_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_user');
    }
};