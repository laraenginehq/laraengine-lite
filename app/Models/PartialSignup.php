<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\PartialSignupFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartialSignup extends Model
{
    /** @use HasFactory<PartialSignupFactory> */
    use HasFactory;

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
