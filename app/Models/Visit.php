<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function userPlace()
    {
        return $this->belongsTo(UserPlace::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photos()
    {
        return $this->hasMany(VisitPhoto::class);
    }

    public function visitSchedule()
    {
        return $this->belongsTo(VisitSchedule::class);
    }

    public function employee()
    {
        return $this->belongsTo(\Modules\Attendance\Models\AttendanceEmployee::class, 'employee_id');
    }
}
