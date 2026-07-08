<?php
 
namespace Modules\Attendance\Models;
 
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
 
class AttendanceEmployee extends Model
{
    protected $table = 'attendance_employees';
    protected $guarded = ['id'];

    protected $casts = [
        'custom_salary_components' => 'array',
    ];
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    public function logs()
    {
        return $this->hasMany(AttendanceLog::class, 'employee_id');
    }
 
    public function fingers()
    {
        return $this->hasMany(AttendanceFinger::class, 'employee_id');
    }

    public function visitSchedules()
    {
        return $this->hasMany(\App\Models\VisitSchedule::class, 'employee_id');
    }

    public function salaryGroup()
    {
        return $this->belongsTo(HrSalaryGroup::class, 'salary_group_id');
    }
}
