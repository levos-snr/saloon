<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    protected $table      = 'tbl_service_category';
    protected $primaryKey = 'Cat_id';
    public    $timestamps = false;

    protected $fillable = ['Cat_name', 'Status'];

    public function serviceSubcategories()
    {
        return $this->hasMany(ServiceSubcategory::class, 'Cat_id', 'Cat_id')
                    ->where('status', 1);
    }
}
