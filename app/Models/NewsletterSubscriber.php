<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = [
        'email',
        'name',
        'source',
        'consented_at',
        'ip_address',
    ];

    protected $casts = [
        'consented_at' => 'datetime',
    ];
}
