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
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lie_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Vote types: relatable, harmless, fucked_up, creative, i_told_this
            $table->enum('vote_type', [
                'relatable',
                'harmless',
                'fucked_up',
                'creative',
                'i_told_this'
            ]);

            $table->timestamps();

            // Prevent duplicate votes: one user can only vote once per type per lie
            $table->unique(['lie_id', 'user_id', 'vote_type']);

            // Indexes for performance
            $table->index(['lie_id', 'vote_type']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
