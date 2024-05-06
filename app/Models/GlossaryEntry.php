<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlossaryEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'glossary_id',
        'source',
        'target',
    ];

    public function glossary()
    {
        return $this->belongsTo(Glossary::class);
    }
}
