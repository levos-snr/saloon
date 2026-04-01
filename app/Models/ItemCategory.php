<?php
// FILE PATH: app/Models/ItemCategory.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemCategory extends Model
{
    protected $table      = 'tbl_item_category';
    protected $primaryKey = 'Item_Cat_id';
    public    $timestamps = false;

    protected $fillable = ['Item_Cat_name', 'Description', 'Status'];

    public function items()
    {
        return $this->hasMany(Item::class, 'Item_Cat_id', 'Item_Cat_id');
    }
}
