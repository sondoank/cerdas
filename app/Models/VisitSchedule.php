<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Attendance\Models\AttendanceEmployee;

class VisitSchedule extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function employee()
    {
        return $this->belongsTo(AttendanceEmployee::class, 'employee_id');
    }

    public function visits()
    {
        return $this->hasMany(Visit::class, 'visit_schedule_id')->orderBy('order_index');
    }
}
