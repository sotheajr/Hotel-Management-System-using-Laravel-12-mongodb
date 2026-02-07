<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Leave extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'leaves';

    protected $fillable = [
        'employee_id',
        'leave_type',
        'from_date',
        'to_date',
        'days',
        'reason',
        'status',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', '_id');
    }
}
