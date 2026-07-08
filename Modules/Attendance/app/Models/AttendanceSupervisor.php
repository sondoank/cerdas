<?php

namespace Modules\Attendance\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSupervisor extends Model
{
    protected $table = 'attendance_supervisors';
    protected $guarded = ['id'];

    protected $casts = [
        'departments' => 'array',
    ];
}
