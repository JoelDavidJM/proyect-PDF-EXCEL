<?php

namespace App\Http\cars\Domains;

use Illuminate\Database\Eloquent\Model;

class BrandDomain extends Model
{
    protected $table = 'brand';
    public $timestamps = false;

    protected $fillable = [
        'Name'
    ];
}
