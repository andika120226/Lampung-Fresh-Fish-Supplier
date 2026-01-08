<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_method',
        'proof_image',
        'amount',
        'status',
        'admin_note',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    /**
     * Relationship: Payment belongs to Order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relationship: Payment verified by Admin
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Get payment method label
     */
    public function getMethodLabelAttribute()
    {
        return match ($this->payment_method) {
            'transfer_bca' => 'Transfer BCA',
            'dana' => 'DANA',
            'qris' => 'QRIS',
            default => $this->payment_method,
        };
    }
}
