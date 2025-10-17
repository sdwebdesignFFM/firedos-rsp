<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;
    use SoftDeletes;

    protected $connection = 'mysql';

    protected $fillable = [
        'name',
        'erp_id',
        'description',
        'price',
        'quantity',
        'is_internal',
        'file_id',
        'published_at',
    ];

    protected $casts = [
        'is_internal' => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Set the price attribute and store it in cents.
     * Get the price attribute and convert it to euros.
     */
    public function price(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value / 100,
            set: fn ($value) => $value * 100,
        );
    }

    public function featuredImage(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getFirstMedia('featured')
        );
    }

    public function gallery(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getMedia('gallery')
        );
    }

    public function file()
    {
        return $this->belongsTo(File::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured')
            ->useDisk('do_public')
            ->singleFile();

        $this->addMediaCollection('gallery')
            ->useDisk('do_public');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(100)
            ->height(100);

        $this->addMediaConversion('medium')
            ->width(500)
            ->height(500);
    }

    public function productCategories(): BelongsToMany
    {
        return $this->belongsToMany(ProductCategory::class);
    }

    public function erpProduct(): BelongsTo
    {
        return $this->belongsTo(ERPProduct::class, 'erp_id', 'MATERIAL');
    }

    public function publish(): void
    {
        $this->update([
            'published_at' => now(),
        ]);
    }

    public function unpublish(): void
    {
        $this->update([
            'published_at' => null,
        ]);
    }

    public function isDigital()
    {
        return (bool) $this->file_id;
    }

    public function digitalProductDownloadLink(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->isDigital() ?
                Storage::disk('do_public')->temporaryUrl(
                    path: $this->file->path,
                    expiration: now()->addMinutes(15),
                ) : null,
        );
    }
}
