<?php

namespace Modules\Attendance\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class HrPayrollRun extends Model
{
    protected $table = 'hr_payroll_runs';
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(HrPayrollDetail::class, 'payroll_run_id');
    }
}
