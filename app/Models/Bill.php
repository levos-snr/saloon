<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $table      = 'tbl_bill';
    protected $primaryKey = 'Bill_id';
    public    $timestamps = false;
    protected $fillable   = ['Reg_id','Item_id','Date','Total_amount','Status'];

    public function customer() { return $this->belongsTo(User::class, 'Reg_id', 'Reg_id'); }
    public function item()     { return $this->belongsTo(Item::class, 'Item_id', 'Item_id'); }
}
