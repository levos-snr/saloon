<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tbl_registration';
    protected $primaryKey = 'Reg_id';
    public $timestamps = false;

    protected $fillable = [
        'F_name',
        'L_name',
        'Gender',
        'House_name',
        'City',
        'Dis_id',
        'Mobile',
        'Email',
        'DOB',
        'Image',
        'Status',
        'last_seen_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'Email' => 'string',
            'Status' => 'integer',
            'DOB' => 'date',
            'last_seen_at' => 'datetime',
        ];
    }

    // Relationships
    public function loginCredentials()
    {
        return $this->hasOne(Login::class, 'Reg_id', 'Reg_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'Reg_no', 'Reg_id');
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class, 'Reg_id', 'Reg_id');
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'Reg_id', 'Reg_id');
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class, 'Reg_id', 'Reg_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'Dis_id', 'Dis_id');
    }

    public function staffDetails()
    {
        return $this->hasOne(Staff::class, 'Reg_id', 'Reg_id');
    }

    public function getFullNameAttribute()
    {
        return $this->F_name . ' ' . $this->L_name;
    }

    public function arConsultationsAsCustomer()
    {
        return $this->hasMany(ArConsultation::class, 'customer_reg_id', 'Reg_id');
    }

    public function arConsultationsAsStaff()
    {
        return $this->hasMany(ArConsultation::class, 'staff_reg_id', 'Reg_id');
    }

    public function beforeAfterGallery()
    {
        return $this->hasMany(BeforeAfterGallery::class, 'customer_reg_id', 'Reg_id');
    }
}
