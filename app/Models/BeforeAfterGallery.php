<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeforeAfterGallery extends Model
{
    protected $table = 'tbl_before_after_gallery';
    protected $primaryKey = 'Gallery_id';

    protected $fillable = [
        'customer_reg_id',
        'staff_reg_id',
        'appointment_id',
        'service_subcategory_id',
        'before_image_path',
        'after_image_path',
        'visibility',
        'notes',
        'captured_at',
    ];

    protected $appends = ['before_image_url', 'after_image_url'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_reg_id', 'Reg_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_reg_id', 'Reg_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'appointment_id', 'App_id');
    }

    public function serviceSubcategory()
    {
        return $this->belongsTo(ServiceSubcategory::class, 'service_subcategory_id', 'ser_cat_id');
    }

    public function getBeforeImageUrlAttribute(): ?string
    {
        return $this->before_image_path ? route('media.show', ['path' => $this->before_image_path]) : null;
    }

    public function getAfterImageUrlAttribute(): ?string
    {
        return $this->after_image_path ? route('media.show', ['path' => $this->after_image_path]) : null;
    }
}
