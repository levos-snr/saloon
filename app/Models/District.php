<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $table      = 'tbl_district';
    protected $primaryKey = 'Dis_id';
    public    $timestamps = false;

    protected $fillable = ['Dis_name'];

    public function users()
    {
        return $this->hasMany(User::class, 'Dis_id', 'Dis_id');
    }
}
