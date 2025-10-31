<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ERPModel extends Model
{
    use HasFactory;

    protected $connection = 'erp';

    public $timestamps = false;

    public $incrementing = false;
}
