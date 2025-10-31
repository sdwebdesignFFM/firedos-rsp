<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ERPReadyShipmentItem extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'erp_ready_shipment_items';

    protected $fillable = [
        'erp_scheduled_order_id',
        'customer_id',
        'item_number',
        'item_type',
        'material_code',
        'material_description',
        'quantity',
        'open_quantity',
        'quantity_unit',
        'desired_delivery_date',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'open_quantity' => 'decimal:2',
        'desired_delivery_date' => 'date',
    ];

    public function erpScheduledOrder()
    {
        return $this->belongsTo(ERPScheduledOrder::class, 'erp_scheduled_order_id');
    }

    public function erpCustomer()
    {
        return $this->belongsTo(ERPCustomer::class, 'customer_id', 'customer_id');
    }
}
