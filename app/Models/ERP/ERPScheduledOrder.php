<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ERPScheduledOrder extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'erp_scheduled_orders';

    protected $fillable = [
        'document_number',
        'document_type',
        'valid_from',
        'customer_id',
        'total_amount',
        'country',
        'sales_department',
        'department_name',
        'contact_number',
        'email'
    ];

    protected $casts = [
        'valid_from' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function erpReadyShipmentItems()
    {
        return $this->hasMany(ERPReadyShipmentItem::class, 'document_number', 'document_number');
    }

    public function erpCustomer(): BelongsTo
    {
        return $this->belongsTo(ERPCustomer::class, 'customer_id', 'customer_id');
    }

    public function items()
    {
        return $this->hasMany(ERPScheduledOrderItem::class, 'erp_scheduled_order_id');
    }
}
