<?php

use App\Models\Pipeline;
use App\Models\Project;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_pipeline', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Project::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Pipeline::class)->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['project_id', 'pipeline_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_pipeline');
    }
};
