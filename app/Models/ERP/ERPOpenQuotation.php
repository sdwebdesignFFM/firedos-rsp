<?php

namespace App\Models\ERP;

use App\Models\Traits\OverridesConnectionWhenTesting;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ERPOpenQuotation extends Model
{
    use HasFactory;
    use OverridesConnectionWhenTesting;

    public $timestamps = false;

    protected $connection = 'erp';

    protected $table = 'tpaulysalt01offerhead';

    protected $primaryKey = 'DOCCON';

    protected $casts = [
        'validfrom' => 'date',
        'validuntil' => 'date',
        'GROSS' => 'float',
        'TOTDISCAMNT' => 'float',
        'GRANDTOTAL' => 'float',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ERPOpenQuotationItem::class, 'DOCNUM', 'docnum');
    }

    public function scopeValid(Builder $query): Builder
    {
        return $query->where('validfrom', '<=', now())
            ->where('validuntil', '>=', now());
    }
}
