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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('author');
            $table->string('role');
            $table->string('company');
            $table->text('quote');
            $table->string('tag')->nullable();
            $table->string('metric')->nullable();
            $table->string('initials', 10)->nullable();
            $table->string('logo')->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->unsignedTinyInteger('row')->default(1);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
