<?php

namespace App\Models\ERP;

use App\Models\Enums\ERPScheduledOrderStatus;
use App\Models\Traits\OverridesConnectionWhenTesting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ERPScheduledOrderTest extends Model
{
    use HasFactory;
    use OverridesConnectionWhenTesting;

    public $timestamps = false;

    protected $connection = 'erp';

    protected $table = 'tpaulysalt011r';

    protected $primaryKey = 'DOCCON';

    protected $casts = [
        'VALIDFROM' => 'date',
        'GRANDTOTAL' => 'decimal:2',
        'ORDSTAT' => ERPScheduledOrderStatus::class,
    ];

    public function erpReadyShipmentItems()
    {
        return $this->hasMany(ERPReadyShipmentItem::class, 'document_number', 'document_number');
    }

    public function erpCustomer(): BelongsTo
    {
        return $this->setConnection('mysql')
            ->belongsTo(ERPCustomer::class, 'CUSTOMER', 'customer_id');
    }

    public function items()
    {
        return $this->hasMany(ERPScheduledOrderItem::class, 'DOCNUM', 'DOCNUM');
    }

    public function scopeOpenOrders(Builder $query): Builder
    {
        return $query->where('ORDSTAT', '<=', 1);
    }
}
