@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title mt-5"><i class="fas fa-receipt"></i> Payment Details</h3>
                </div>
                <div class="col-auto float-right ml-auto">
                    <a href="{{ route('payments.index') }}" class="btn btn-primary btn-rounded">
                        <i class="fas fa-arrow-left"></i> Back to Payments
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <!-- Payment Information Card -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-receipt"></i> Payment Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Payment ID:</strong></p>
                                <p class="badge badge-success" style="font-size: 12px; padding: 8px;">{{ $payment->_id }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Payment Date:</strong></p>
                                <p><small>
                                    @try
                                        {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M, Y H:i') }}
                                    @catch
                                        {{ $payment->payment_date }}
                                    @endtry
                                </small></p>
                            </div>
                        </div>

                        <table class="table table-sm table-borderless">
                            <tbody>
                                <tr>
                                    <td><strong>Amount:</strong></td>
                                    <td class="text-right">
                                        <span class="badge badge-primary">{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Payment Method:</strong></td>
                                    <td class="text-right">
                                        @if($payment->payment_method == 'bakong')
                                            <span class="badge badge-info">🏧 Bakong QR</span>
                                        @elseif($payment->payment_method == 'aba')
                                            <span class="badge badge-info">🏦 ABA Wing</span>
                                        @elseif($payment->payment_method == 'credit_card')
                                            <span class="badge badge-info">💳 Credit Card</span>
                                        @elseif($payment->payment_method == 'cash')
                                            <span class="badge badge-info">💵 Cash</span>
                                        @elseif($payment->payment_method == 'bank_transfer')
                                            <span class="badge badge-info">🏛️ Bank Transfer</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($payment->payment_method) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td class="text-right">
                                        @if($payment->payment_status == 'completed')
                                            <span class="badge badge-success">✓ Completed</span>
                                        @elseif($payment->payment_status == 'pending')
                                            <span class="badge badge-warning">⏳ Pending</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($payment->payment_status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($payment->transaction_code)
                                <tr>
                                    <td><strong>Transaction Code:</strong></td>
                                    <td class="text-right">
                                        <code>{{ $payment->transaction_code }}</code>
                                    </td>
                                </tr>
                                @endif
                                @if($payment->note)
                                <tr>
                                    <td><strong>Note:</strong></td>
                                    <td class="text-right">
                                        <small>{{ $payment->note }}</small>
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Booking Information Card -->
                @if($payment->booking)
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Booking Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless">
                            <tbody>
                                <tr>
                                    <td><strong>Booking ID:</strong></td>
                                    <td class="text-right">
                                        <span class="badge badge-primary">{{ $payment->booking->bkg_id }}</span>
                                    </td>
                                </tr>
                                @if($payment->booking->customer)
                                <tr>
                                    <td><strong>Customer:</strong></td>
                                    <td class="text-right">{{ $payment->booking->customer->name }}</td>
                                </tr>
                                @endif
                                @if($payment->booking->room)
                                <tr>
                                    <td><strong>Room:</strong></td>
                                    <td class="text-right">{{ $payment->booking->room->name }} ({{ $payment->booking->room_type }})</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Check-in:</strong></td>
                                    <td class="text-right">
                                        @try
                                            {{ \Carbon\Carbon::createFromFormat('d/m/Y', $payment->booking->arrival_date)->format('d M, Y') }}
                                        @catch
                                            {{ $payment->booking->arrival_date }}
                                        @endtry
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Check-out:</strong></td>
                                    <td class="text-right">
                                        @try
                                            {{ \Carbon\Carbon::createFromFormat('d/m/Y', $payment->booking->depature_date)->format('d M, Y') }}
                                        @catch
                                            {{ $payment->booking->depature_date }}
                                        @endtry
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Total Price:</strong></td>
                                    <td class="text-right">
                                        <span class="badge badge-success">${{ number_format($payment->booking->total_price, 2) }}</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                <!-- Invoice Information Card -->
                @if($payment->invoice)
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-file-invoice-dollar"></i> Invoice Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless">
                            <tbody>
                                <tr>
                                    <td><strong>Invoice #:</strong></td>
                                    <td class="text-right">
                                        <span class="badge badge-warning">{{ $payment->invoice->invoice_number }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Invoice Date:</strong></td>
                                    <td class="text-right">{{ $payment->invoice->invoice_date }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Due Date:</strong></td>
                                    <td class="text-right">{{ $payment->invoice->due_date }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Total Amount:</strong></td>
                                    <td class="text-right">
                                        <span class="badge badge-primary">{{ $payment->invoice->currency }} {{ number_format($payment->invoice->total_amount, 2) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Paid Amount:</strong></td>
                                    <td class="text-right">
                                        <span class="badge badge-info">{{ $payment->invoice->currency }} {{ number_format($payment->invoice->paid_amount, 2) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Balance:</strong></td>
                                    <td class="text-right">
                                        <span class="badge badge-warning">{{ $payment->invoice->currency }} {{ number_format($payment->invoice->balance, 2) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td class="text-right">
                                        @if($payment->invoice->invoice_status == 'paid')
                                            <span class="badge badge-success">✓ Paid</span>
                                        @elseif($payment->invoice->invoice_status == 'partial')
                                            <span class="badge badge-warning">⚠ Partial</span>
                                        @else
                                            <span class="badge badge-danger">✗ Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>

            <!-- QR Code Section (if Bakong payment) -->
            @if($payment->payment_method == 'bakong' && $bakongQr)
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-qrcode"></i> Bakong QR Code</h5>
                    </div>
                    <div class="card-body text-center">
                        <p class="text-muted mb-3"><small>Scan to complete payment:</small></p>
                        <div class="mb-4 p-3 bg-light rounded" style="display: flex; align-items: center; justify-content: center; min-height: 250px;">
                            {!! $bakongQr !!}
                        </div>
                        <p class="text-muted"><small>Amount: {{ $payment->currency }} {{ number_format($payment->amount, 2) }}</small></p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-3">
                    <a href="{{ route('payments.edit', $payment->_id) }}" class="btn btn-warning btn-block">
                        <i class="fas fa-edit"></i> Edit Payment
                    </a>
                    <button type="button" class="btn btn-danger btn-block mt-2" data-toggle="modal" data-target="#deleteModal">
                        <i class="fas fa-trash"></i> Delete Payment
                    </button>
                </div>
            </div>
            @else
            <div class="col-md-4">
                <!-- Action Buttons -->
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-cogs"></i> Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('payments.edit', $payment->_id) }}" class="btn btn-warning btn-block mb-2">
                            <i class="fas fa-edit"></i> Edit Payment
                        </a>
                        <button type="button" class="btn btn-danger btn-block" data-toggle="modal" data-target="#deleteModal">
                            <i class="fas fa-trash"></i> Delete Payment
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle"></i> Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this payment?</p>
                <p class="text-muted"><small>Payment ID: {{ $payment->_id }}</small></p>
                <p class="text-muted"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('payments.destroy', $payment->_id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Payment</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
