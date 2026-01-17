<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * venueModel - Venue for presentation sessions
 */
class venueModel extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'venues';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'VenueID';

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
        'VenueID',
        'RoomName',
        'Capacity',
        'Location',
        'IsAvailable',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'IsAvailable' => 'boolean',
        'Capacity' => 'integer',
    ];

    /**
     * Get the presentation sessions hosted at this venue
     */
    public function presentationSessions()
    {
        return $this->hasMany(presentationSessionModel::class, 'VenueID', 'VenueID');
    }

    /**
     * Generate VenueID
     */
    public static function generateVenueID(): string
    {
        $lastVenue = self::orderBy('VenueID', 'desc')->first();
        
        if ($lastVenue) {
            $lastNumber = (int) substr($lastVenue->VenueID, 1);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return 'V' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }
}
