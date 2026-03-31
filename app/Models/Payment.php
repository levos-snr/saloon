<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'tbl_payment';
    protected $primaryKey = 'Pay_id';
    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Card_no',
        'Cvv',
        'Bank',
        'Expiry',
    ];

    protected $casts = [
        'Cvv' => 'integer',
        'Expiry' => 'date',
    ];

    // Hide sensitive information
    protected $hidden = [
        'Card_no',
        'Cvv',
    ];
}
