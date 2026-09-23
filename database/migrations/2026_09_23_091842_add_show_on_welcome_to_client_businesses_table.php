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
        Schema::table('client_businesses', function (Blueprint $table) {
            $table->boolean('show_on_welcome')->default(false)->after('notes')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('client_businesses', function (Blueprint $table) {
            $table->dropColumn('show_on_welcome');
        });
    }
};
