<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    protected $table      = 'tbl_leave';
    protected $primaryKey = 'Leave_id';
    public    $timestamps = false;
    protected $fillable   = ['Reg_id','Section','Date','Reason','Status'];

    public function user() { return $this->belongsTo(User::class, 'Reg_id', 'Reg_id'); }
}
