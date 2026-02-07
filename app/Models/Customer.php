<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Customer extends Model
{
    protected $connection = 'mongodb'; // MongoDB connection
    protected $collection = 'customers'; // Collection name

    protected $fillable = [
        'bkg_customer_id',
        'name',
        'room_type',
        'total_numbers',
        'date',
        'time',
        'arrival_date',
        'depature_date',
        'email',
        'ph_number',
        'fileupload',
        'message',
    ];

    /** Generate ID automatically */
    protected static function boot()
    {
        parent::boot();

        self::creating(function ($model) {
            $latestUser = self::orderBy('bkg_customer_id', 'desc')->first();
            $nextID = $latestUser ? intval(substr($latestUser->bkg_customer_id, 3)) + 1 : 1;
            $model->bkg_customer_id = 'BC-' . sprintf("%04d", $nextID);

            while (self::where('bkg_customer_id', $model->bkg_customer_id)->exists()) {
                $nextID++;
                $model->bkg_customer_id = 'BC-' . sprintf("%04d", $nextID);
            }
        });
        
    }
    public function bookings()
{
    return $this->hasMany(Booking::class, 'customer_id', '_id');
}
}
