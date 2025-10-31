<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ERPOpenQuotationItem extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $connection = 'erp';

    protected $table = 'tpaulysalt01offeritem';

    protected $primaryKey = 'DOCCON';

    protected $casts = [
        'DESDLVDATE' => 'date',
        'QUANTITY' => 'float',
        'GROSS' => 'float',
    ];

    public function openQuotation(): BelongsTo
    {
        return $this->belongsTo(ERPOpenQuotation::class, 'DOCNUM', 'docnum');
    }
}
