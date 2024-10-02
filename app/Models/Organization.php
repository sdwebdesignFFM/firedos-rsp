<?php

namespace App\Models;

use App\Models\ERP\ERPCustomer;
use App\Models\Traits\Addressable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Organization extends Model
{
    use HasFactory;
    use Searchable;
    use Addressable;
    use SoftDeletes;

    protected $fillable = [
        'erp_id',
        'name',
        'additional_information',
        'logo',
    ];

    protected $with = ['billingAddress', 'shippingAddress'];

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'erp_id' => $this->erp_id,
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function erpCustomer(): BelongsTo
    {
        return $this->belongsTo(ERPCustomer::class, 'customer_id', 'erp_id');
    }

    public function scopeSearch(Builder $query, string $value)
    {
        $ids = self::search($value)
            ->get()
            ->pluck('id')
            ->toArray();

        $orders = array_map(function ($item) {
            return "id = {$item} desc";
        }, $ids);
        $rawOrder = implode(', ', $orders);

        return $query->whereIn('id', $ids)->orderByRaw($rawOrder);
    }
}
