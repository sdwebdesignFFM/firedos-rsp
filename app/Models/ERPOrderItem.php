<?php

namespace App\Models;

use App\Models\ERP\ERPModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ERPOrderItem extends ERPModel
{
    use HasFactory;

    protected $table = 'picitem';

    protected $primaryKey = 'ORDERNUM';

    protected $fillable = [
        'ORDERNUM',
        'MATERIAL',
        'QUANTITY',
        'PRICE',
        'COMMENT',
    ];
}
