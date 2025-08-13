<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ClientService extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'service_id',
        'name',
        'date_creation',
        'date_renew',
        'date_expiration',
        'paid',
        'action',
        'renew_type',
        'subtype', 
    ];

    protected $dates = [
        'date_creation',
        'date_renew',
        'date_expiration',
        'created_at',
        'updated_at'
    ];


    protected $casts = [
        'date_creation' => 'datetime',
        'date_expiration' => 'datetime',
        'date_renew' => 'datetime',
        'paid' => 'boolean'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }


    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function latestInvoice()
    {
        return $this->hasOne(Invoice::class)->latest();
    }

    public function getIsPaidAttribute()
    {
        return $this->latestInvoice?->status === 'paid';
    }
}

