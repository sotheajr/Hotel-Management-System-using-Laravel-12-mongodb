<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\BSON\ObjectId;

class Booking extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'bookings';

    protected $fillable = [
        'bkg_id',
        'customer_id',
        'room_id',
        'room_type',
        'employee_id',
        'total_numbers',
        'date',
        'time',
        'arrival_date',
        'depature_date',
        'email',
        'ph_number',
        'fileupload',
        'message',
        'room_rent',
        'extra_bed',
        'service_charge',
        'vat',
        'total_price',
    ];

    /** Relationships */

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', '_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id', '_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', '_id');
    }

    /** Auto Booking ID */
    protected static function boot()
    {
        parent::boot();

        self::creating(function ($model) {
            $latest = self::orderBy('bkg_id', 'desc')->first();
            $nextID = $latest ? intval(substr($latest->bkg_id, 3)) + 1 : 1;
            $model->bkg_id = 'BK-' . sprintf("%04d", $nextID);
        });
    }
}
