<?php

use App\Models\File;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! app()->runningUnitTests()) {
            $files = File::query()
                ->where('mime_type', 'like', 'image/%')
                ->orWhere('mime_type', 'like', 'video/%')
                ->orWhere('mime_type', 'like', 'application/pdf')
                ->get();

            foreach ($files as $file) {
                dispatch(fn () => $file->createThumbnail());
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        File::query()
            ->where('mime_type', 'like', 'image/%')
            ->orWhere('mime_type', 'like', 'video/%')
            ->orWhere('mime_type', 'like', 'application/pdf')
            ->update(['thumbnail_path' => null]);
    }
};
