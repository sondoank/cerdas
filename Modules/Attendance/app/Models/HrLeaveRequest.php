<?php
 
namespace Modules\Attendance\Models;
 
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
 
class HrLeaveRequest extends Model
{
    protected $table = 'hr_leave_requests';
    protected $guarded = ['id'];
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    public function employee()
    {
        return $this->belongsTo(AttendanceEmployee::class, 'employee_id');
    }
 
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
