<?php

namespace App\Models\ERP;

use App\Models\Traits\OverridesConnectionWhenTesting;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ERPScheduledOrderItem extends Model
{
    use HasFactory;
    use OverridesConnectionWhenTesting;

    protected $connection = 'erp';

    protected $table = 'tpaulysalt012';

    protected $primaryKey = 'DOCCON';

    public $timestamps = false;

    protected $casts = [
        'QUANTITY' => 'float',
        'AVAILQTY' => 'float',
        'DESDLVDATE' => 'date',
    ];

    public function erpScheduledOrder(): BelongsTo
    {
        return $this->belongsTo(ERPScheduledOrder::class, 'DOCNUM', 'DOCNUM');
    }

    public function scopeOnlyOpenItems($query)
    {
        return $query->where('AVAILQTY', '>', 0);
    }
}
