<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'payments';

   protected $fillable = [
    'invoice_id',
    'booking_id',
    'customer_id',
    'amount',
    'currency',
    'payment_method',
    'payment_status',
    'transaction_code',
    'payment_date',
    'received_by',
    'note',
];


    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id', '_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', '_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', '_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by', '_id');
    }
}
