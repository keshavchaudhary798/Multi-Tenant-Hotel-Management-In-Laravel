<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'booking_id', 
        'invoice_number', 
        'subtotal', 
        'tax_amount', 
        'discount_amount', 
        'total_amount', 
        'amount_paid', 
        'balance_due', 
        'status', 
        'notes'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
