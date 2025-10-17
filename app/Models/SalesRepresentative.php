<?php

namespace App\Models;

use App\Models\ERP\ERPModel;

class SalesRepresentative extends ERPModel
{
    public $timestamps = false;

    protected $table = 'tpaulysalesdept';

    protected $primaryKey = 'SALDEPT';

    protected $fillable = [
        'SALDEPT',
        'DEPTNAME',
    ];
}
