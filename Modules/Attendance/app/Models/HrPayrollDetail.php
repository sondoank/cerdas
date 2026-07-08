<?php

namespace Modules\Attendance\Models;

use Illuminate\Database\Eloquent\Model;

class HrPayrollDetail extends Model
{
    protected $table = 'hr_payroll_details';
    protected $guarded = ['id'];

    public function payrollRun()
    {
        return $this->belongsTo(HrPayrollRun::class, 'payroll_run_id');
    }

    public function employee()
    {
        return $this->belongsTo(AttendanceEmployee::class, 'employee_id');
    }
}
