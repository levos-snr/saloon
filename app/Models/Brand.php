<?php
// FILE PATH: app/Models/Brand.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table      = 'tbl_brand';
    protected $primaryKey = 'Brand_id';
    public    $timestamps = false;

    protected $fillable = ['Brand_name', 'Status'];

    public function items()
    {
        return $this->hasMany(Item::class, 'Brand_id', 'Brand_id');
    }
}
