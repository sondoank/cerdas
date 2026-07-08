<?php
 
namespace Modules\Attendance\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class HrShiftDefinition extends Model
{
    protected $table = 'hr_shift_definitions';
    protected $guarded = ['id'];
 
    public function pattern()
    {
        return $this->belongsTo(HrWorkPattern::class, 'pattern_id');
    }
 
    public function schedules()
    {
        return $this->hasMany(HrEmployeeSchedule::class, 'shift_id');
    }
}
