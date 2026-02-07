@extends('layouts.master')

@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <h3 class="page-title mt-5">Edit Payment</h3>
        </div>

        <form action="{{ route('payments.update', $payment->_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Amount</label>
                <input type="number" name="amount" class="form-control" value="{{ $payment->amount }}" required>
            </div>

            <div class="form-group">
                <label>Payment Method</label>
                <select name="payment_method" class="form-control">
                    <option value="cash" {{ $payment->payment_method=='cash' ? 'selected' : '' }}>Cash</option>
                    <option value="bakong" {{ $payment->payment_method=='bakong' ? 'selected' : '' }}>Bakong</option>
                    <option value="aba" {{ $payment->payment_method=='aba' ? 'selected' : '' }}>ABA</option>
                    <option value="bank_transfer" {{ $payment->payment_method=='bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="credit_card" {{ $payment->payment_method=='credit_card' ? 'selected' : '' }}>Credit Card</option>
                </select>
            </div>

            <div class="form-group">
                <label>Payment Date</label>
                <input type="datetime-local" name="payment_date" class="form-control" value="{{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d\TH:i') }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update Payment</button>
        </form>
    </div>
</div>
@endsection
