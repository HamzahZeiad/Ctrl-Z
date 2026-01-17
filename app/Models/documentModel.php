<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * documentModel - Document submitted by students
 */
class documentModel extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'documents';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'DocID';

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
        'DocID',
        'MatricID',
        'DocType',
        'FilePath',
        'UploadDate',
        'Status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'UploadDate' => 'date',
    ];

    /**
     * Get the student that owns the document
     */
    public function student()
    {
        return $this->belongsTo(\App\Modules\Module1_UP\Models\studentModel::class, 'MatricID', 'MatricID');
    }

    /**
     * Generate DocID
     */
    public static function generateDocID(): string
    {
        $year = date('Y');
        $lastDoc = self::where('DocID', 'like', "DOC{$year}%")
                       ->orderBy('DocID', 'desc')
                       ->first();
        
        if ($lastDoc) {
            $lastNumber = (int) substr($lastDoc->DocID, 7);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return 'DOC' . $year . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }
}
