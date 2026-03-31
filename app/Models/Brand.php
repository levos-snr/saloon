<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

// ── Brand ──────────────────────────────────────────────────────────────────────
// Save as: app/Models/Brand.php
class Brand extends Model {
    protected $table = 'tbl_brand'; protected $primaryKey = 'Brand_id'; public $timestamps = false;
    protected $fillable = ['Brand_name','Status'];
}
