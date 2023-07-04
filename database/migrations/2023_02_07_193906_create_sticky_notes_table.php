<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\StickyNote;
use App\Models\Board;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sticky_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Board::class)
                ->index()
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->foreignIdFor(StickyNote::class, 'parent_id')
                ->nullable()
                ->index()
                ->constrained('sticky_notes')
                ->nullOnDelete();
            $table->foreignIdFor(User::class)
                ->index()
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->string('locale')->default('de');
            $table->string('type');
            $table->string('title');
            $table->text('body');
            $table->boolean('is_pinned')->default(false);
            $table->string('color')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignIdFor(User::class, 'verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->boolean('is_public')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sticky_notes');
    }
};
