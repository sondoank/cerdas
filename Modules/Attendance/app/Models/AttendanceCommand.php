<?php
 
namespace Modules\Attendance\Models;
 
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
 
class AttendanceCommand extends Model
{
    protected $table = 'attendance_commands';
    protected $guarded = ['id'];
 
    public function device()
    {
        return $this->belongsTo(AttendanceDevice::class, 'device_sn', 'sn');
    }
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
