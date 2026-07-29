<?php

use App\Models\Department;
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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type'); // capex, opex, maintenance
            $table->string('system_type'); // rooftop, ground_mounted, solar_park, floating, hybrid
            $table->string('client_name');
            $table->string('location');
            $table->decimal('capacity_kwp', 12, 2); // e.g. 5000.00 kWp = 5 MWp
            $table->decimal('budget', 15, 2)->default(0);
            $table->decimal('contract_value', 15, 2)->default(0);
            $table->string('status')->default('planning'); // planning, in_progress, on_hold, completed, cancelled
            $table->date('start_date')->nullable();
            $table->date('target_completion_date')->nullable();
            $table->text('description')->nullable();
            $table->foreignIdFor(Department::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(User::class, 'project_manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
