<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'service',
        'type',
        'subtype',
        'price',
        'mensual_price',
        'trimestre_price',
    ];

    protected $casts = [
        'price' => 'float',
        'mensual_price' => 'float',
        'trimestre_price' => 'float',
    ];


    public function clientServices()
    {
        return $this->hasMany(ClientService::class);
    }
}
