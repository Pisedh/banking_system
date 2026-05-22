<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [
        'user_id',
        'account_number',
        'balance',
        'status'
    ];

    protected $casts = [
        'balance' => 'decimal:2'
    ];

    public function user(){
        return $this->belongsTo(User::class)
    }

}
