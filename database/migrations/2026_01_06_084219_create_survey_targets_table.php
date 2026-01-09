<?php

use App\Models\Survey;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Survey::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->morphs('targetable');
            $table->timestamps();

            $table->unique(['survey_id', 'targetable_type', 'targetable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_targets');
    }
};
