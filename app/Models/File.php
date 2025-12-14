<?php

namespace App\Models;

use App\Events\FileDeletedEvent;
use App\Models\Traits\Shareable;
use App\Models\Traits\Taggable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Laravel\Scout\Searchable;
use Spatie\Image\Image;

class File extends Model
{
    use HasFactory;
    use HasUlids;
    use Searchable;
    use Shareable;
    use Taggable;

    protected $fillable = [
        'folder_id',
        'onedrive_id',
        'owner_id',
        'name',
        'path',
        'thumbnail_path',
        'mime_type',
        'size',
        'extension',
    ];

    protected $with = ['tags'];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($file) {
            Storage::delete($file->path);
            event(new FileDeletedEvent($file));
        });
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function canWriteByUser(): Attribute
    {
        return Attribute::make(
            get: fn () => auth()->user()?->canWriteFile($this) ?? false
        );
    }

    public function canDeleteByUser(): Attribute
    {
        return Attribute::make(
            get: fn () => auth()->user()?->canDeleteFile($this) ?? false
        );
    }

    protected function signedUrl(): Attribute
    {
        $expirationDuration = now()->addMinutes(1);

        return Attribute::make(
            get: fn () => Storage::temporaryUrl(
                $this->path,
                $expirationDuration
            )
        );
    }

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->thumbnail_path
                ? Storage::temporaryUrl($this->thumbnail_path, now()->addMinutes(1))
                : null
        );
    }

    public function createThumbnail(): void
    {
        if ($this->isPDF()) {
            $this->createThumbnailFromPDF();
        }

        if ($this->isImage()) {
            $this->createThumbnailFromImage();
        }

        if ($this->isVideo()) {
            $this->createThumbnailFromVideo();
        }
    }

    private function isPDF(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    private function isImage(): bool
    {
        return preg_match('/^image\//', $this->mime_type);
    }

    private function isVideo(): bool
    {
        return str_starts_with($this->mime_type, 'video/');
    }

    /**
     * Generates a thumbnail from a PDF file.
     */
    private function createThumbnailFromPDF(): void
    {
        $originalFile = Storage::disk('do')->get($this->path);

        if (! $originalFile) {
            return;
        }

        $tempFilePath = 'thumbnails'.$this->path;

        try {
            if (Storage::disk('local')->put($tempFilePath, $originalFile)) {
                $thumbnailPath = 'thumbnails/'.$this->id.'.jpg';
                $pdf = new \Spatie\PdfToImage\Pdf(Storage::disk('local')->path($tempFilePath));

                $pdf->selectPage(1)
                    ->thumbnailSize(400, 565)
                    ->save(Storage::disk('local')->path($thumbnailPath));

                Storage::disk('local')->delete($tempFilePath);
                $this->updateThumbnailPath($thumbnailPath);
            }
        } catch (\Exception $e) {
            throw $e;
        }
    }

    private function createThumbnailFromImage(): void
    {
        $originalFile = Storage::disk('do')->get($this->path);
        if (! $originalFile) {
            return;
        }

        $tempFilePath = 'thumbnails'.$this->path;
        try {
            if (Storage::disk('local')->put($tempFilePath, $originalFile)) {
                $image = Image::load(Storage::disk('local')->path($tempFilePath));
                $aspectRatio = $image->getWidth() / $image->getHeight();

                $newWidth = 400;
                $newHeight = $newWidth / $aspectRatio;

                $thumbnailPath = 'thumbnails/'.$this->id.'.jpg';
                $image
                    ->resize($newWidth, $newHeight)
                    ->save(Storage::disk('local')->path($thumbnailPath));

                Storage::disk('local')->delete($tempFilePath);
                $this->updateThumbnailPath($thumbnailPath);
            }
        } catch (\Exception $e) {
            \Sentry\captureException($e);
        }
    }

    private function createThumbnailFromVideo(): void
    {
        $originalFile = Storage::disk('do')->get($this->path);
        if (! $originalFile) {
            return;
        }

        $tempVideoPath = 'thumbnails'.$this->path;
        $thumbnailPath = 'thumbnails/'.$this->id.'.jpg';

        try {
            Storage::disk('local')->put($tempVideoPath, $originalFile);
            $videoFullPath = Storage::disk('local')->path($tempVideoPath);
            $thumbFullPath = Storage::disk('local')->path($thumbnailPath);

            // Use ffmpeg directly via Process to avoid extra dependencies
            $ffmpegPath = config('media-library.ffmpeg_path', '/usr/bin/ffmpeg');
            $process = new \Symfony\Component\Process\Process([
                $ffmpegPath,
                '-i', $videoFullPath,
                '-ss', '00:00:01',
                '-vframes', '1',
                '-vf', 'scale=400:-1',
                '-y',
                $thumbFullPath,
            ]);
            $process->run();

            Storage::disk('local')->delete($tempVideoPath);

            if ($process->isSuccessful() && file_exists($thumbFullPath)) {
                $this->updateThumbnailPath($thumbnailPath);
            }
        } catch (\Exception $e) {
            Storage::disk('local')->delete($tempVideoPath);
            \Sentry\captureException($e);
        }
    }

    public function updateThumbnailPath(string $thumbnailPath): void
    {
        Storage::disk('do')->put($thumbnailPath, Storage::disk('local')->get($thumbnailPath));
        Storage::disk('local')->delete($thumbnailPath);

        $this->update([
            'thumbnail_path' => $thumbnailPath,
        ]);
    }

    public function isOneDriveFile(): bool
    {
        return ! is_null($this->onedrive_id);
    }

    public function getUrl()
    {
        //
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'extension' => $this->extension,
            'mime_type' => $this->mime_type,
            'size' => $this->size,
            'owner_id' => $this->owner_id,
            'folder_id' => $this->folder_id,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
