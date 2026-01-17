<?php

use App\Models\Survey;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_user_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Survey::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignIdFor(User::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->string('status')->default('pending');
            $table->string('completion_token', 32)->nullable()->index();
            $table->unsignedInteger('display_count')->default(0);
            $table->dateTime('remind_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['survey_id', 'user_id']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_user_responses');
    }
};
