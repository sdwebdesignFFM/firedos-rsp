<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ERPOpenQuotationItem extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'erp_open_quotation_items';

    protected $fillable = [
        'erp_open_quotation_id',
        'item_number',
        'item_type',
        'material_code',
        'material_description',
        'quantity',
        'quantity_unit',
        'gross_amount',
        'desired_delivery_date',
    ];

    protected $casts = [
        'desired_delivery_date' => 'date',
    ];

    public function openQuotation(): BelongsTo
    {
        return $this->belongsTo(ERPOpenQuotation::class);
    }

    public function grossAmount(): Attribute
    {
        return new Attribute(
            get: fn($value) => $value / 100,
            set: fn($value) => $value * 100,
        );
    }
}
