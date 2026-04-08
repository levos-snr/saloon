<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArConsultation extends Model
{
    protected $table = 'tbl_ar_consultation';
    protected $primaryKey = 'Ar_id';
    public $timestamps = true;

    protected $fillable = [
        'customer_reg_id',
        'staff_reg_id',
        'service_subcategory_id',
        'before_image_path',
        'reference_image_path',
        'result_image_path',
        'prompt',
        'skin_tone',
        'preferred_style_notes',
        'trending_style',
        'status',
        'ai_response',
        'error_message',
    ];

    protected $appends = [
        'before_image_url',
        'reference_image_url',
        'result_image_url',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_reg_id', 'Reg_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_reg_id', 'Reg_id');
    }

    public function serviceSubcategory()
    {
        return $this->belongsTo(ServiceSubcategory::class, 'service_subcategory_id', 'ser_cat_id');
    }

    public function getBeforeImageUrlAttribute(): ?string
    {
        return $this->before_image_path ? route('media.show', ['path' => $this->before_image_path]) : null;
    }

    public function getReferenceImageUrlAttribute(): ?string
    {
        return $this->reference_image_path ? route('media.show', ['path' => $this->reference_image_path]) : null;
    }

    public function getResultImageUrlAttribute(): ?string
    {
        return $this->result_image_path ? route('media.show', ['path' => $this->result_image_path]) : null;
    }
}
