<?php
 
namespace Modules\Attendance\Models;
 
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
 
class AttendanceDevice extends Model
{
    protected $table = 'attendance_devices';
    protected $primaryKey = 'sn';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    public function commands()
    {
        return $this->hasMany(AttendanceCommand::class, 'device_sn', 'sn');
    }
}
