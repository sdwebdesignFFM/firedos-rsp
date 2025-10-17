<?php

namespace App\Models;

use App\Models\ERP\ERPModel;

class ERPCountry extends ERPModel
{
    public $timestamps = false;

    protected $table = 'iasbas003';

    protected $primaryKey = 'COUNTRY';

    protected $fillable = [
        'COUNTRY',
        'COMPANY',
        'COUNTRY',
        'ALTCOUN',
        'INTCODE',
        'ISECMEMBER',
        'COUNTRYIND',
        'STEXT',
        'CURRENCY',
        'ECMEMBERSINCE',
        'LANGU',
        'STEXT2',
        'CREATEDBY',
        'CREATEDAT',
        'CHANGEDBY',
        'CHANGEDAT',
    ];
}
