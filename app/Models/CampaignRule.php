<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignRule extends Model
{
    protected $table = 'tbl_campaign_rule';
    protected $primaryKey = 'Rule_id';

    protected $fillable = [
        'name',
        'type',
        'is_active',
        'conditions_json',
        'benefit_json',
        'priority',
        'validity_days',
        'cooldown_days',
    ];
}
