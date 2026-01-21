<?php

namespace App\Http\cars\Domains;

use Illuminate\Database\Eloquent\Model;

class PriceDomain extends Model
{
    protected $table = 'price';
    public $timestamps = false;

    protected $fillable = [
        'Amount',
        'CurrencyCode'
    ];
}
