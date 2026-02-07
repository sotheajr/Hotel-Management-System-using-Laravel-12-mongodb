<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Room extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'rooms'; 

    protected $fillable = [
        'bkg_room_id',
        'name',
        'room_type',
        'ac_non_ac',
        'food',
        'bed_count',
        'charges_for_cancellation',
        'rent',
        'fileupload',
        'message',
        'status',
    ];

    // Generate custom ID
    protected static function boot()
    {
        parent::boot();

        self::creating(function ($model) {
            $latestRoom = self::orderBy('bkg_room_id', 'desc')->first();
            $nextID = $latestRoom ? intval(substr($latestRoom->bkg_room_id, 3)) + 1 : 1;
            $model->bkg_room_id = 'BR-' . sprintf("%04d", $nextID);

            while (self::where('bkg_room_id', $model->bkg_room_id)->exists()) {
                $nextID++;
                $model->bkg_room_id = 'BR-' . sprintf("%04d", $nextID);
            }
        });
    }
    public function bookings()
{
    return $this->hasMany(Booking::class, 'room_id', '_id');
}

}
