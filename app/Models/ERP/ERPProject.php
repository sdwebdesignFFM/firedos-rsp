<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ERPProject extends ERPModel
{
    protected $table = 'fdaditoproj';

    protected $primaryKey = 'PRONUM';

    protected $keyType = 'string';

    protected $fillable = [
        'CLIENT',
        'PRONUM',
        'TITEL',
        'CONTACTNUM',
        'STATUS',
        'PHASE',
        'PROSTART',
        'PROBABILITY',
        'CCOUNTRY',
        'COUNTRY',
        'INFORMATION',
        'VOLUME',
        'CREATEDBY',
        'CREATEDAT',
        'CHANGEDBY',
        'CHANGEDAT',
        'PROJECTNUMBER',
        'RELATION_ID',
        'WONLOST',
        'INFO2',
        'SPPROTECT',
        'ISSPPROTECT',
        'COMPANY',
        'ISDELETE',
    ];

    protected function casts(): array
    {
        return [
            'PROSTART' => 'date',
            'CREATEDAT' => 'datetime',
            'CHANGEDAT' => 'datetime',
            'PROBABILITY' => 'integer',
            'VOLUME' => 'integer',
            'PROJECTNUMBER' => 'integer',
            'ISSPPROTECT' => 'boolean',
            'ISDELETE' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('ISDELETE', 0);
    }

    public function erpCustomer(): BelongsTo
    {
        return $this->setConnection('mysql')
            ->belongsTo(ERPCustomer::class, 'CONTACTNUM', 'customer_id');
    }
}
