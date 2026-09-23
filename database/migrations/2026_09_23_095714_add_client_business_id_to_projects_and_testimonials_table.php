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
            $table->foreignId('client_business_id')->nullable()->after('id')->constrained('client_businesses')->nullOnDelete();
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->foreignId('client_business_id')->nullable()->after('id')->constrained('client_businesses')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropConstrainedForeignId('client_business_id');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropConstrainedForeignId('client_business_id');
        });
    }
};
