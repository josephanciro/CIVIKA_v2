<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'approved_budget')) {
                $table->decimal('approved_budget', 15, 2)->nullable();
            }
            if (! Schema::hasColumn('projects', 'scope')) {
                $table->text('scope')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'scope')) {
                $table->dropColumn('scope');
            }
        });
    }
};