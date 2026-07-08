<?php
 
namespace Modules\Attendance\Models;
 
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
 
class HrEmployeeSchedule extends Model
{
    protected $table = 'hr_employee_schedules';
    protected $guarded = ['id'];
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    public function employee()
    {
        return $this->belongsTo(AttendanceEmployee::class, 'employee_id');
    }
 
    public function shift()
    {
        return $this->belongsTo(HrShiftDefinition::class, 'shift_id');
    }
}
