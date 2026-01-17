<?php

namespace App\Modules\Module1_UP\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\panelAssignmentModel;

/**
 * lecturerModel - Lecturer profile linked to User
 */
class lecturerModel extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'lecturers';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'StaffID';

    /**
     * Indicates if the IDs are auto-incrementing.
     */
    public $incrementing = false;

    /**
     * The data type of the primary key.
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'StaffID',
        'UserID',
        'Expertise',
        'Role',
    ];

    /**
     * Get the user that owns the lecturer profile
     */
    public function user()
    {
        return $this->belongsTo(userModel::class, 'UserID', 'UserID');
    }

    /**
     * Get panel assignments for this lecturer
     */
    public function panelAssignments()
    {
        return $this->hasMany(panelAssignmentModel::class, 'StaffID', 'StaffID');
    }

    /**
     * Generate StaffID if not provided
     */
    public static function generateStaffID(): string
    {
        $lastLecturer = self::orderBy('StaffID', 'desc')->first();
        
        if ($lastLecturer) {
            $lastNumber = (int) substr($lastLecturer->StaffID, 1);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return 'L' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
