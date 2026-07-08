<?php
 
namespace Modules\Attendance\Models;
 
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
 
class HrWorkPattern extends Model
{
    protected $table = 'hr_work_patterns';
    protected $guarded = ['id'];
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    public function shifts()
    {
        return $this->hasMany(HrShiftDefinition::class, 'pattern_id');
    }
}
