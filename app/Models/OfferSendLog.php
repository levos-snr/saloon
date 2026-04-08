<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferSendLog extends Model
{
    protected $table = 'tbl_offer_send_log';
    protected $primaryKey = 'Log_id';

    protected $fillable = [
        'offer_id',
        'channel',
        'status',
        'details',
        'sent_at',
    ];
}
