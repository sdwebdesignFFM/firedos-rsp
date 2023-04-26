<?php

use App\Models\Comment;
use App\Models\User;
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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Comment::class, 'parent_id')
                ->nullable()
                ->constrained('comments')
                ->nullOnDelete();
            $table->foreignIdFor(User::class)
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->text('body');
            $table->boolean('is_public')->default(true);
            $table->timestamp('verified_at')->nullable();
            $table->foreignIdFor(User::class, 'verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->morphs('commentable');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
