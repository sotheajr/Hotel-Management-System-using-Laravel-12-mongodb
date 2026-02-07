<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class RoomType extends Model
{
    protected $connection = 'mongodb'; // connect to MongoDB
    protected $collection = 'room_types';

    protected $fillable = ['room_name'];
}
