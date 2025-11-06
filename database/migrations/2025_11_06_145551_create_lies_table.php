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
        Schema::create('lies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('lie_categories')->onDelete('set null');

            // Core lie content
            $table->text('lie_told'); // What you said
            $table->text('actual_truth'); // What really happened
            $table->string('told_to')->nullable(); // Who you lied to (boss, partner, friend, etc.)
            $table->text('reason')->nullable(); // Why you lied

            // Metadata
            $table->integer('severity')->default(5); // 1-10 scale
            $table->boolean('is_public')->default(false); // Posted to public feed
            $table->string('anonymous_hash', 64)->nullable()->unique(); // One-way hash for anonymity
            $table->timestamp('occurred_at')->nullable(); // When the lie happened

            // Moderation
            $table->integer('flag_count')->default(0);
            $table->boolean('is_hidden')->default(false);
            $table->text('moderator_notes')->nullable();

            // Engagement metrics (cached for performance)
            $table->integer('relatable_count')->default(0);
            $table->integer('harmless_count')->default(0);
            $table->integer('fucked_up_count')->default(0);
            $table->integer('creative_count')->default(0);
            $table->integer('i_told_this_count')->default(0);
            $table->integer('comment_count')->default(0);

            $table->timestamps();
            $table->softDeletes(); // Allow users to delete their lies

            // Indexes for performance
            $table->index(['user_id', 'is_public']);
            $table->index(['is_public', 'created_at']);
            $table->index(['is_public', 'is_hidden']);
            $table->index('anonymous_hash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lies');
    }
};
