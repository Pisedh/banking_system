<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'sender_account_id',
        'receiver_account_id',
        'amount',
        'status',
        'description',

    ];

     protected $casts = [
        'amount' => 'decimal:2',
    ];

    // sender account
    public function sender()
    {
        return $this->belongsTo(
            Account::class,
            'sender_account_id'
        );
    }

    // receiver account
    public function receiver()
    {
        return $this->belongsTo(
            Account::class,
            'receiver_account_id'
        );
    }
}
