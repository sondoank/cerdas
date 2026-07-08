<?php

namespace Modules\Attendance\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class HrPayrollHistory extends Model
{
    protected $table = 'hr_payroll_histories';
    protected $guarded = ['id'];
    
    protected $casts = [
        'has_requested_slip' => 'boolean',
        'requested_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function employee()
    {
        return $this->belongsTo(AttendanceEmployee::class, 'employee_id');
    }
}
