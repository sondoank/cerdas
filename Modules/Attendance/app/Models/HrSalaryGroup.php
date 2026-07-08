<?php

namespace Modules\Attendance\Models;

use Illuminate\Database\Eloquent\Model;

class HrSalaryGroup extends Model
{
    protected $table = 'hr_salary_groups';
    protected $guarded = ['id'];

    protected $casts = [
        'base_salary'     => 'decimal:2',
        'overtime_rate'   => 'decimal:2',
        'late_penalty'    => 'decimal:2',
        'absence_penalty' => 'decimal:2',
        'leave_daily_pay' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function employees()
    {
        return $this->hasMany(AttendanceEmployee::class, 'salary_group_id');
    }
}
