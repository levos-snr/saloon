<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Login extends Model
{
    protected $table = 'tbl_login';
    protected $primaryKey = 'Log_id';
    public $timestamps = false;

    protected $fillable = [
        'Username',
        'Password',
        'Role_id',
        'Reg_id',
        'Status',
    ];

    protected $casts = [
        'Role_id' => 'integer',
        'Reg_id' => 'integer',
        'Status' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'Reg_id', 'Reg_id');
    }

    public function getRole()
    {
        return match($this->Role_id) {
            0 => 'Admin',
            1 => 'Customer',
            2 => 'Staff',
            default => 'Unknown'
        };
    }
}
