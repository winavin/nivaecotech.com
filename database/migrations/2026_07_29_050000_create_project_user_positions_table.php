<?php

use App\Models\Position;
use App\Models\Project;
use App\Models\ProjectUserPosition;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('project_user_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Project::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Position::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(ProjectUserPosition::class, 'parent_project_user_position_id')
                ->nullable()
                ->constrained('project_user_positions')
                ->nullOnDelete();
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->index(['project_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_user_positions');
    }
};
