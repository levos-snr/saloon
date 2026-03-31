<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemCategory extends Model
{
    protected $table      = 'tbl_item_category';
    protected $primaryKey = 'Item_Cat_id';
    public    $timestamps = false;
    protected $fillable   = ['Item_Cat_name', 'Description', 'Status'];
}
