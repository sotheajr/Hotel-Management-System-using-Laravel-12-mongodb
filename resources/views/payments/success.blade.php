@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <!-- Success Alert -->
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <div class="row">
                        <div class="col-md-1 text-center">
                            <i class="fas fa-check-circle" style="font-size: 40px;"></i>
                        </div>
                        <div class="col-md-11">
                            <h4 class="alert-heading mt-5">Payment Recorded Successfully!</h4>
                            <p class="mb-0">Your payment has been recorded and saved to the system.</p>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>

                <!-- Payment Details Card -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-receipt"></i> Payment Confirmation</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Payment ID:</strong></p>
                                <p class="badge badge-success" style="font-size: 12px; padding: 8px;">{{ $payment->_id }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Payment Date:</strong></p>
                                <p><small>{{ $payment->payment_date }}</small></p>
                            </div>
                        </div>

                        <table class="table table-sm table-borderless">
                            <tbody>
                                <tr>
                                    <td><strong>Amount Paid:</strong></td>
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
                                        <span class="badge badge-success">✓ {{ ucfirst($payment->payment_status) }}</span>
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

                <!-- QR Code Section (if Bakong payment) -->
                @if($payment->payment_method == 'bakong' && $bakongQr)
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-qrcode"></i> Bakong QR Code</h5>
                    </div>
                    <div class="card-body text-center">
                        <p class="text-muted mb-3"><small>Scan this QR code to complete your payment:</small></p>
                        <div class="mb-4 p-3 bg-light rounded" style="display: flex; align-items: center; justify-content: center; min-height: 250px;">
                            {!! $bakongQr !!}
                        </div>
                        <p class="text-muted"><small>Amount: {{ $payment->currency }} {{ number_format($payment->amount, 2) }}</small></p>
                        <hr>
                        <h6 class="mb-2"><strong>How to Pay:</strong></h6>
                        <ol class="text-left" style="font-size: 13px; max-width: 300px; margin: 0 auto;">
                            <li>Open ABA Wing or Bakong app</li>
                            <li>Tap "Scan QR Code"</li>
                            <li>Point camera at QR code</li>
                            <li>Verify amount: {{ $payment->currency }} {{ number_format($payment->amount, 2) }}</li>
                            <li>Confirm and complete payment</li>
                        </ol>
                    </div>
                </div>
                @endif

                <!-- Telegram Notification Status -->
                @if($telegramSent)
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fab fa-telegram"></i> <strong>Telegram Notification Sent!</strong><br>
                    Payment confirmation has been sent to your Telegram account.
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="mt-4 text-center">
                    <a href="{{ route('form/allbooking') }}" class="btn btn-primary btn-lg rounded-0">
                        <i class="fas fa-arrow-left"></i> Back to Bookings
                    </a>
                    <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-lg rounded-0">
                        <i class="fas fa-list"></i> View All Payments
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
