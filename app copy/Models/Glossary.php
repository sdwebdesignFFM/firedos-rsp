<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Glossary extends Model
{
    use HasFactory;

    protected $fillable = [
        'glossary_id',
        'name',
        'source_lang',
        'target_lang',
    ];

    public function entries()
    {
        return $this->hasMany(GlossaryEntry::class);
    }
}
