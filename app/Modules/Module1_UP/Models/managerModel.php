<?php

namespace App\Modules\Module1_UP\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\presentationSessionModel;

/**
 * managerModel - Manager profile linked to User
 */
class managerModel extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'managers';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'ManagerID';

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
        'ManagerID',
        'UserID',
        'Department',
    ];

    /**
     * Get the user that owns the manager profile
     */
    public function user()
    {
        return $this->belongsTo(userModel::class, 'UserID', 'UserID');
    }

    /**
     * Get presentation sessions scheduled by this manager
     */
    public function presentationSessions()
    {
        return $this->hasMany(presentationSessionModel::class, 'ManagerID', 'ManagerID');
    }

    /**
     * Generate ManagerID if not provided
     */
    public static function generateManagerID(): string
    {
        $lastManager = self::orderBy('ManagerID', 'desc')->first();
        
        if ($lastManager) {
            $lastNumber = (int) substr($lastManager->ManagerID, 1);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return 'M' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
