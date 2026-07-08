<?php

namespace Modules\Attendance\Models;

use Illuminate\Database\Eloquent\Model;

class ManualPayrollEntry extends Model
{
    protected $table = 'manual_payroll_entries';
    protected $guarded = ['id'];

    protected $casts = [
        'days_present'   => 'integer',
        'overtime_hours' => 'float',
        'late_minutes'   => 'integer',
        'days_absent'    => 'integer',
        'bonus_pct'      => 'float',
    ];

    public function employee()
    {
        return $this->belongsTo(AttendanceEmployee::class, 'employee_id');
    }
}
