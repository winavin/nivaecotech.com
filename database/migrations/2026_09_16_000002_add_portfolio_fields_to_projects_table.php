<?php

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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('publish_status', 20)->default('published')->after('status')->index();
            $table->string('capacity_display', 50)->nullable()->after('capacity_kwp');
            $table->string('execution_type', 50)->nullable()->after('system_type');
            $table->string('unit', 20)->default('MWh')->after('capacity_display');
            $table->boolean('is_featured')->default(false)->after('publish_status')->index();
            $table->integer('sort_order')->default(0)->after('is_featured')->index();
            $table->string('client_logo')->nullable()->after('description');
            $table->string('banner_image')->nullable()->after('client_logo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'publish_status',
                'capacity_display',
                'execution_type',
                'unit',
                'is_featured',
                'sort_order',
                'client_logo',
                'banner_image',
            ]);
        });
    }
};
