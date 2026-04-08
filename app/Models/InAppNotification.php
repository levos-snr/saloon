<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InAppNotification extends Model
{
    protected $table = 'tbl_notification';
    protected $primaryKey = 'Not_id';
    public $timestamps = false;

    protected $fillable = [
        'Reg_id',
        'Title',
        'Message',
        'Type',
        'Link',
        'Is_read',
        'Read_at',
        'Created_at',
    ];

    protected $casts = [
        'Is_read' => 'integer',
        'Read_at' => 'datetime',
        'Created_at' => 'datetime',
    ];
}
