<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ERPOpenQuotation extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'erp_open_quotations';

    protected $fillable = [
        'document_number',
        'customer_id',
        'customer_name',
        'gross_amount',
        'total_discount_amount',
        'grand_total',
        'sales_department',
        'currency',
        'valid_from',
        'valid_until',
    ];

    protected $casts = [
        'valid_from' => 'date',
        'valid_until' => 'date',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ERPOpenQuotationItem::class, 'erp_open_quotation_id');
    }

    public function grossAmount(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value / 100,
            set: fn($value) => $value * 100,
        );
    }

    public function totalDiscountAmount(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value / 100,
            set: fn($value) => $value * 100,
        );
    }

    public function grandTotal(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value / 100,
            set: fn($value) => $value * 100,
        );
    }
}
