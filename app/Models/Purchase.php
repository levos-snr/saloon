<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $table      = 'tbl_purchase';
    protected $primaryKey = 'Pur_id';
    public    $timestamps = false;
    protected $fillable   = ['Reg_id','Date','Item_id','Quantity','Total','Status'];

    public function customer() { return $this->belongsTo(User::class, 'Reg_id', 'Reg_id'); }
    public function item()     { return $this->belongsTo(Item::class, 'Item_id', 'Item_id'); }
}
