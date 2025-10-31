<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationBudget extends Model
{
    /** @use HasFactory<\Database\Factories\OrganizationBudgetFactory> */
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'year',
        'budget_amount',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function budgetAmount(): Attribute
    {
        return new Attribute(
            get: fn (mixed $value) => $value / 100,
            set: fn (mixed $value) => $value * 100,
        );
    }
}
