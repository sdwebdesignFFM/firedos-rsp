<?php

namespace App\Models;

use App\Models\Enums\AddressType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'addressable_id',
        'addressable_type',
        'street',
        'zip_code',
        'city',
        'state',
        'country',
        'phone',
        'email',
        'type',
    ];

    protected $casts = [
        'type' => AddressType::class,
    ];

    public function addressable(): MorphTo
    {
        return $this->morphTo();
    }
}
