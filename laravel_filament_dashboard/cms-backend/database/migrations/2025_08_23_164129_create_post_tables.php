<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('editor_id')->constrained('editors')->onDelete('cascade');
            $table->foreignId('task_id')->nullable()->constrained('editor_tasks')->onDelete('set null');
            
            $table->string('title');
            $table->text('content')->nullable();
            $table->string('media_url')->nullable();
            $table->enum('type', ['post', 'reel'])->default('post');
            
            // approval flow
            $table->enum('status', ['draft', 'pending_review', 'approved', 'rejected'])->default('draft');
            $table->text('admin_feedback')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
