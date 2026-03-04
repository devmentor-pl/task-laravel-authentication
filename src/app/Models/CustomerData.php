<?php

namespace App\Models;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;

class CustomerData extends Model
{
    protected $fillable = [
        'name',
        'customer_id',
        'user_id',
        'date_sold',
        'date_delivered',
        'product_name',
        'price',
        'vat',
        'invoice_uuid',
        'version',
        'is_active',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
