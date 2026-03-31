<?php
// app/Models/Appointment.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Appointment extends Model {
    protected $table = 'tbl_appointment';
    protected $primaryKey = 'App_id';
    public $timestamps = false;
    protected $fillable = ['Reg_no','Cat_id','ser_cat_id','Date','Time','Staff_id','Status'];
    public function customer() { return $this->belongsTo(User::class,'Reg_no','Reg_id'); }
    public function staff()    { return $this->belongsTo(User::class,'Staff_id','Reg_id'); }
    public function serviceCategory()    { return $this->belongsTo(ServiceCategory::class,'Cat_id','Cat_id'); }
    public function serviceSubcategory() { return $this->belongsTo(ServiceSubcategory::class,'ser_cat_id','ser_cat_id'); }
}
