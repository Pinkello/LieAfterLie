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
        Schema::create('lie_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // white_lie, omission, exaggeration, fabrication
            $table->string('label');
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#6B7280'); // hex color for UI
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lie_categories');
    }
};
