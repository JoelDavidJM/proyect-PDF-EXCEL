<?php

namespace App\Http\cars\Domains;

use Illuminate\Database\Eloquent\Model;

class WarrantyDomain extends Model
{
    protected $table = 'warranty';
    public $timestamps = false;

    protected $fillable = [
        'Duration',
    ];
}
