<?php

namespace App\Http\cars\Domains;

use Illuminate\Database\Eloquent\Model;

class CodeDomain extends Model
{
    protected $table = 'code';
    public $timestamps = false;

    protected $fillable = [
        'CarCode',
        'CarBrandId',
        'PriceId',
        'WarrantyId'
    ];

    public function brand()
    {
        return $this->belongsTo(BrandDomain::class, 'CarBrandId');
    }
    public function price()
    {
        return $this->belongsTo(PriceDomain::class, 'PriceId');
    }
    public function warranty()
    {
        return $this->belongsTo(WarrantyDomain::class, 'WarrantyId');
    }

}
