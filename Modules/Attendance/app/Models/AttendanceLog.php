<?php
 
namespace Modules\Attendance\Models;
 
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
 
class AttendanceLog extends Model
{
    protected $table = 'attendance_logs';
    protected $guarded = ['id'];
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    public function employee()
    {
        return $this->belongsTo(AttendanceEmployee::class, 'employee_id');
    }
}
