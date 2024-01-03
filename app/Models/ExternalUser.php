<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;

class ExternalUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
    ];

    protected $hidden = [
        'token',
    ];

    protected static function booted()
    {
        static::creating(function (ExternalUser $externalUser) {
            $externalUser->token = str()->random(64);
        });
    }

    public function shares()
    {
        return $this->hasMany(Share::class);
    }

    public function createSignedUrl()
    {
        return URL::signedRoute('external-users.files.index', [
            'externalUser' => $this->id,
            'token' => $this->token,
        ]);
    }
}
