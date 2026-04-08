<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyLedger extends Model
{
    protected $table = 'tbl_loyalty_ledger';
    protected $primaryKey = 'Ledger_id';

    protected $fillable = [
        'reg_id',
        'source_type',
        'source_id',
        'points_delta',
        'balance_after',
        'meta_json',
    ];
}
