@extends('layouts.master')
@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white text-center mt-5">
                    <h4>Payment Receipt</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Invoice #:</strong> {{ $payment->invoice->invoice_number }}</p>
                            <p><strong>Invoice Date:</strong> {{ $payment->invoice->invoice_date }}</p>
                            <p><strong>Payment Date:</strong> {{ $payment->payment_date }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Payment Status:</strong> <span class="badge badge-{{ $payment->payment_status == 'paid' ? 'success' : 'warning' }}">{{ ucfirst($payment->payment_status) }}</span></p>
                            <p><strong>Transaction Code:</strong> {{ $payment->transaction_code ?? 'N/A' }}</p>
                            <p><strong>Received By:</strong> {{ $payment->received_by }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Amount Breakdown</h6>
                            <p><strong>Amount Paid:</strong> {{ $payment->currency }} {{ number_format($payment->amount, 2) }}</p>
                            <p><strong>Payment Method:</strong> {{ $payment->payment_method }}</p>
                            <p><strong>Currency:</strong> {{ $payment->currency }}</p>
                            <p><strong>Exchange Rate:</strong> {{ $payment->exchange_rate ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Invoice Summary</h6>
                            <p><strong>Total Amount:</strong> {{ $payment->invoice->currency }} {{ number_format($payment->invoice->total_amount, 2) }}</p>
                            <p><strong>Previously Paid:</strong> {{ $payment->invoice->currency }} {{ number_format($payment->invoice->paid_amount - $payment->amount, 2) }}</p>
                            <p><strong>Current Payment:</strong> {{ $payment->currency }} {{ number_format($payment->amount, 2) }}</p>
                            <p><strong>Remaining Balance:</strong> {{ $payment->invoice->currency }} {{ number_format($payment->invoice->balance, 2) }}</p>
                        </div>
                    </div>

                    <hr>

                    @if ($bakongQr || $qrImage)
                    <div class="row text-center mb-3">
                        @if ($bakongQr)
                        <div class="col-md-6">
                            <h6>Bakong/ABA QR Code</h6>
                            {!! $bakongQr !!}
                            <p class="text-muted mt-2"><small>Scan with ABA Wing or Bakong app</small></p>
                        </div>
                        @endif
                        
                        @if ($qrImage)
                        <div class="col-md-6">
                            <h6>Invoice QR Code</h6>
                            {!! $qrImage !!}
                            <p class="text-muted mt-2"><small>Invoice Reference</small></p>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if ($payment->note)
                    <div class="alert alert-info">
                        <strong>Note:</strong> {{ $payment->note }}
                    </div>
                    @endif

                    <hr>

                    <div class="text-center mt-3">
                        <button class="btn btn-primary" onclick="window.print()">
                            <i class="fas fa-print"></i> Print Invoice
                        </button>
                        <a href="{{ route('payments.index') }}" class="btn btn-secondary">Back to Payments</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body {
            background: white;
        }
        .btn {
            display: none;
        }
        .card {
            border: none;
            box-shadow: none;
        }
    }
</style>
@endsection
