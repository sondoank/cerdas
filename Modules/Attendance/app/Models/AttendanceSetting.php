<?php
 
namespace Modules\Attendance\Models;
 
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
 
class AttendanceSetting extends Model
{
    protected $table = 'attendance_settings';
    protected $guarded = ['id'];
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
