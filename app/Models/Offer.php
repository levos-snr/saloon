<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $table = 'tbl_offer';
    protected $primaryKey = 'Offer_id';

    protected $fillable = [
        'rule_id',
        'reg_id',
        'code',
        'title',
        'description',
        'discount_percent',
        'discount_amount',
        'min_spend',
        'status',
        'offer_payload_json',
        'generated_at',
        'expires_at',
        'redeemed_at',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
        'expires_at' => 'datetime',
        'redeemed_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'reg_id', 'Reg_id');
    }
}
