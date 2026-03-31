<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table      = 'tbl_item';
    protected $primaryKey = 'Item_id';
    public    $timestamps = false;
    protected $fillable   = ['Item_name','Brand_id','Item_Cat_id','Item_price','Item_stock','Item_image','status'];

    public function brand()    { return $this->belongsTo(Brand::class, 'Brand_id', 'Brand_id'); }
    public function category() { return $this->belongsTo(ItemCategory::class, 'Item_Cat_id', 'Item_Cat_id'); }
}
