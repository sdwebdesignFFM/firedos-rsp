<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_id',
        'user_id',
        'ip_address',
        'user_agent',
        'referrer_url',
        'action_type',
        'status',
    ];

    protected $casts = [
        'ip_address' => 'ip',
    ];

    public function file()
    {
        return $this->belongsTo(File::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
