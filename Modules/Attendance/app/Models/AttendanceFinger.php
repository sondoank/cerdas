<?php
 
namespace Modules\Attendance\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class AttendanceFinger extends Model
{
    protected $table = 'attendance_fingers';
    protected $guarded = ['id'];
 
    public function employee()
    {
        return $this->belongsTo(AttendanceEmployee::class, 'employee_id');
    }
}
