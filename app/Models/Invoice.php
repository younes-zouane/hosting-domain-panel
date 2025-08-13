<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_service_id',
        'amount',
        'issued_at',
        'due_at',
        'status',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'due_at' => 'datetime',
    ];

    public function clientService()
    {
        return $this->belongsTo(ClientService::class);
    }

    public function client()
    {
        return $this->through('clientService')->has('client');
    }
}
