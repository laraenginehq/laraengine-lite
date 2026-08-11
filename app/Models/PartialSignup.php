<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartialSignup extends Model
{
    protected $fillable = [
        'name',
        'email',
        'signup_source',
        'ip_address',
        'converted_at',
    ];

    protected $casts = [
        'converted_at' => 'datetime',
    ];
}
