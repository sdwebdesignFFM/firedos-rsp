<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradeShowRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'trade_show_name',
        'location',
        'starts_at',
        'ends_at',
        'exhibits_details',
        'tools_needed',
        'shipping_method',
        'banner_type',
        'banner_quantity',
        'rollup_type',
        'rollup_quantity',
        'brochure_type',
        'brochure_quantity',
        'flyer_type',
        'flyer_quantity',
        'giveaway_type',
        'giveaway_quantity',
        'documentation_stand_type',
        'documentation_stand_quantity',
        'brochure_stand_needed',
        'table_cloths_needed',
        'additional_equipment',
        'exhibitor_pass_names',
        'parking_tickets_quantity',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'exhibitor_pass_names' => 'array',
        'brochure_stand_needed' => 'boolean',
    ];
}
