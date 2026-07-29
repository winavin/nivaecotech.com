<?php

use App\Models\ClientBusiness;
use App\Models\Pipeline;
use App\Models\PipelineStage;
use App\Models\Product;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Project::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(ClientBusiness::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(Pipeline::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(PipelineStage::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(Product::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(User::class, 'assigned_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('name');
            $table->text('description')->nullable();
            $table->string('temperature')->default('warm');
            $table->string('priority')->default('medium');
            $table->decimal('size', 15, 2)->nullable();
            $table->string('location')->nullable();
            $table->decimal('estimated_value', 15, 2)->nullable();
            $table->integer('position')->default(1);
            $table->string('source')->nullable();
            $table->integer('score')->default(0);
            $table->date('expected_close_date')->nullable();
            $table->timestamp('won_at')->nullable();
            $table->timestamp('lost_at')->nullable();
            $table->text('lost_reason')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->json('extra')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
