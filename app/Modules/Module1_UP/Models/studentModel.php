<?php

namespace App\Modules\Module1_UP\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\documentModel;
use App\Models\presentationSessionModel;

/**
 * studentModel - Student profile linked to User
 */
class studentModel extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'students';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'MatricID';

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
        'MatricID',
        'UserID',
        'Program',
        'Semester',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'Semester' => 'integer',
    ];

    /**
     * Get the user that owns the student profile
     */
    public function user()
    {
        return $this->belongsTo(userModel::class, 'UserID', 'UserID');
    }

    /**
     * Get documents submitted by this student
     */
    public function documents()
    {
        return $this->hasMany(documentModel::class, 'MatricID', 'MatricID');
    }

    /**
     * Get presentation sessions where this student defends
     */
    public function presentationSessions()
    {
        return $this->hasMany(presentationSessionModel::class, 'MatricID', 'MatricID');
    }

    /**
     * Generate MatricID if not provided
     */
    public static function generateMatricID(): string
    {
        $year = date('Y');
        $lastStudent = self::where('MatricID', 'like', "S{$year}%")
                          ->orderBy('MatricID', 'desc')
                          ->first();
        
        if ($lastStudent) {
            $lastNumber = (int) substr($lastStudent->MatricID, 5);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return 'S' . $year . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }
}
