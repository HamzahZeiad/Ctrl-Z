<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * panelAssignmentModel - Panel member assignment to presentation sessions
 */
class panelAssignmentModel extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'panel_assignments';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'PanelID';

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
        'PanelID',
        'SessionID',
        'StaffID',
        'Role',
    ];

    /**
     * Get the presentation session for this assignment
     */
    public function presentationSession()
    {
        return $this->belongsTo(presentationSessionModel::class, 'SessionID', 'SessionID');
    }

    /**
     * Get the lecturer assigned to this panel
     */
    public function lecturer()
    {
        return $this->belongsTo(\App\Modules\Module1_UP\Models\lecturerModel::class, 'StaffID', 'StaffID');
    }

    /**
     * Generate PanelID
     */
    public static function generatePanelID(): string
    {
        $lastPanel = self::orderBy('PanelID', 'desc')->first();
        
        if ($lastPanel) {
            $lastNumber = (int) substr($lastPanel->PanelID, 1);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return 'P' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
