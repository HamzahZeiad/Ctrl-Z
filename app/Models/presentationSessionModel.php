<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * presentationSessionModel - Presentation/defense session
 */
class presentationSessionModel extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'presentation_sessions';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'SessionID';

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
        'SessionID',
        'VenueID',
        'MatricID',
        'ManagerID',
        'SessionDate',
        'StartTime',
        'EndTime',
        'SessionType',
        'Status',
        'Duration',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'SessionDate' => 'date',
        'StartTime' => 'datetime:H:i',
        'EndTime' => 'datetime:H:i',
        'Duration' => 'integer',
    ];

    /**
     * Get the venue hosting this session
     */
    public function venue()
    {
        return $this->belongsTo(venueModel::class, 'VenueID', 'VenueID');
    }

    /**
     * Get the student defending in this session
     */
    public function student()
    {
        return $this->belongsTo(\App\Modules\Module1_UP\Models\studentModel::class, 'MatricID', 'MatricID');
    }

    /**
     * Get the manager who scheduled this session
     */
    public function manager()
    {
        return $this->belongsTo(\App\Modules\Module1_UP\Models\managerModel::class, 'ManagerID', 'ManagerID');
    }

    /**
     * Get the panel assignments for this session
     */
    public function panelAssignments()
    {
        return $this->hasMany(panelAssignmentModel::class, 'SessionID', 'SessionID');
    }

    /**
     * Generate SessionID
     */
    public static function generateSessionID(): string
    {
        $year = date('Y');
        $lastSession = self::where('SessionID', 'like', "SES{$year}%")
                           ->orderBy('SessionID', 'desc')
                           ->first();
        
        if ($lastSession) {
            $lastNumber = (int) substr($lastSession->SessionID, 7);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return 'SES' . $year . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }
}
