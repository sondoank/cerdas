<?php

namespace Modules\Attendance\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Attendance\Database\Factories\HrSettingFactory;

class HrSetting extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
}
