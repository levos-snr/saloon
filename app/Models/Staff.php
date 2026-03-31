<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'tbl_staff';
    protected $primaryKey = 'Detail_id';
    public $timestamps = false;

    protected $fillable = [
        'Reg_id',
        'Cat_id',
        'Qualification',
        'University',
        'Year_of_pass',
        'Experience',
    ];

    protected $casts = [
        'Reg_id' => 'integer',
        'Cat_id' => 'integer',
        'Year_of_pass' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'Reg_id', 'Reg_id');
    }

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'Cat_id', 'Cat_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'Staff_id', 'Reg_id');
    }
}
