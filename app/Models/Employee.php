<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\BSON\ObjectId;

class Employee extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'employees';

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'role',
        'salary',
        'address',
        'image',
    ];

    protected $casts = [
        'salary' => 'double',
    ];
    // Relationship to Leave
    public function leaves()
    {
        return $this->hasMany(Leave::class, 'employee_id', '_id');
    }
    public function bookings()
{
    return $this->hasMany(Booking::class, 'employee_id', '_id');
}

}
