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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('tagline');
            $table->integer('season')->default(1);
            $table->text('problem_statement');
            $table->json('features');
            $table->json('tech_stack');
            $table->enum('status', ['planning', 'in_progress', 'deployed', 'completed'])->default('in_progress');
            $table->string('demo_link')->nullable();
            $table->string('github_link')->nullable();
            $table->string('youtube_link')->nullable();
            $table->string('thumbnail_url');
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('views_count')->default(0)->index();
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
