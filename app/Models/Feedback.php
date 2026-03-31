<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table      = 'tbl_feedback';
    protected $primaryKey = 'Feed_id';
    public    $timestamps = false;
    protected $fillable   = ['Reg_id','Date','Feed_msg','status'];

    public function user() { return $this->belongsTo(User::class, 'Reg_id', 'Reg_id'); }
}
