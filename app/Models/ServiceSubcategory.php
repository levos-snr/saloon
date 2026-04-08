<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceSubcategory extends Model
{
    protected $table      = 'tbl_category';
    protected $primaryKey = 'ser_cat_id';
    public    $timestamps = false;

    protected $fillable = ['ser_cat_name', 'Cat_id', 'ser_cat_price', 'status'];

    public function serviceCategory()
    {
        return $this->belongsTo(ServiceCategory::class, 'Cat_id', 'Cat_id');
    }

    public function arConsultations()
    {
        return $this->hasMany(ArConsultation::class, 'service_subcategory_id', 'ser_cat_id');
    }
}
