<?php

namespace App\Models\Traits;

use App\Models\Address;
use App\Models\Enums\AddressType;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait Addressable
{
    public function addresses(): MorphMany
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function billingAddress()
    {
        return $this->morphOne(Address::class, 'addressable')
            ->ofMany([], fn ($query) => $query->where('type', AddressType::BILLING));
    }

    public function shippingAddress()
    {
        return $this->morphOne(Address::class, 'addressable')
            ->ofMany([], fn ($query) => $query->where('type', AddressType::SHIPPING));
    }
}
