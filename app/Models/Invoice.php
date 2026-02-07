<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'invoices';

    protected $fillable = [
        'booking_id',
        'customer_id',
        'invoice_number',
        'invoice_date',
        'due_date',
        'subtotal',
        'tax',
        'service_charge',
        'discount',
        'total_amount',
        'paid_amount',
        'balance',
        'invoice_status',
        'currency',
        'note',
        'created_by',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class, 'invoice_id', '_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', '_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', '_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', '_id');
    }
}
