<?php

namespace App\Models;

use App\Models\ERP\ERPModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ERPProduct extends ERPModel
{
    use HasFactory;

    protected $table = 'paulybast03';

    protected $fillable = [
        'MATERIAL',
        'PCUNIT',
        'STEXT',
        'LTEXT',
        'PACKPRICE',
        'MATCOND',
    ];

    public function product(): HasOne
    {
        return $this->hasOne(Product::class, 'erp_id', 'MATERIAL');
    }
}
