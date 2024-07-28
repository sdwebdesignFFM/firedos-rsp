<?php

namespace App\Models;

use App\Models\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProductCategory extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'name',
    ];

    protected $sluggableAttribute = 'name';

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }
}
