<?php

namespace App\Models;

use App\Models\Enums\TradeShowRequestMaterialType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class TradeShowRequestMaterial extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\TradeShowRequestMaterialFactory> */
    use HasFactory;

    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'type',
        'material_number',
    ];

    protected function casts(): array
    {
        return [
            'type' => TradeShowRequestMaterialType::class,
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->useDisk('do_public')
            ->singleFile();
    }
}
