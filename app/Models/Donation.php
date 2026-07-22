<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'amount', 'purpose', 'note',
        'merchant_request_id', 'checkout_request_id',
        'mpesa_receipt', 'status', 'result_desc',
    ];
}