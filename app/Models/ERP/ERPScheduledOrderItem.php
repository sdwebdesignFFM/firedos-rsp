<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ERPScheduledOrderItem extends Model
{
    use HasFactory;

    protected $table = 'erp_scheduled_order_items';
    public $timestamps = false;

    protected $fillable = [
        'erp_scheduled_order_id',
        'item_number',
        'item_type',
        'material_code',
        'material_description',
        'quantity',
        'quantity_unit',
        'gross_amount',
        'desired_delivery_date'
    ];

    protected $casts = [
        'desired_delivery_date' => 'date',
    ];

    public function grossAmount(): Attribute
    {
        return new Attribute(
            get: fn($value) => $value / 100,
            set: fn($value) => $value * 100,
        );
    }

    public function erpScheduledOrder(): BelongsTo
    {
        return $this->belongsTo(ERPScheduledOrder::class);
    }
}
