@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="content container-fluid">
        <div class="row mb-4">
            <div class="col-md-12 mt-5">
                <div class="page-header">
                    <h3 class="page-title"><i class="fas fa-money-bill-wave "></i> Record Payment</h3>
                </div>
            </div>
        </div>

        @if ($invoice)
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
            @endif

            <!-- Booking & Invoice Information -->
            <div class="row">
                @if ($booking)
                <div class="col-lg-4">
                    <div class="card mb-3 shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Booking Details</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-2"><strong>Booking ID:</strong><br><span class="badge badge-primary" style="font-size: 12px;">{{ $booking->bkg_id }}</span></p>
                            @if ($booking->customer)
                            <p class="mb-2"><strong>Customer:</strong><br><small>{{ $booking->customer->name }}</small></p>
                            @endif
                            @if ($booking->room)
                            <p class="mb-2"><strong>Room:</strong><br><small>{{ $booking->room->name }} <span class="badge badge-secondary">{{ $booking->room_type }}</span></small></p>
                            @endif
                            <p class="mb-2"><strong>Members:</strong> <span class="badge badge-info">{{ $booking->total_numbers }}</span></p>
                            <hr class="my-2">
                            <p class="mb-2"><strong>Check-in:</strong><br>
                                <small>
                                    <button type="button" class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#dateCalculationModal" title="Click to see calculation">
                                        @try
                                            {{ \Carbon\Carbon::createFromFormat('d/m/Y', $booking->arrival_date)->format('d M, Y') }}
                                        @catch
                                            {{ $booking->arrival_date }}
                                        @endtry
                                        <i class="fas fa-calculator"></i>
                                    </button>
                                </small>
                            </p>
                            <p class="mb-2"><strong>Check-out:</strong><br>
                                <small>
                                    <button type="button" class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#dateCalculationModal" title="Click to see calculation">
                                        @try
                                            {{ \Carbon\Carbon::createFromFormat('d/m/Y', $booking->depature_date)->format('d M, Y') }}
                                        @catch
                                            {{ $booking->depature_date }}
                                        @endtry
                                        <i class="fas fa-calculator"></i>
                                    </button>
                                </small>
                            </p>
                            <hr class="my-2">
                            <p class="mb-1"><strong>Email:</strong><br><small>{{ $booking->email }}</small></p>
                            <p class="mb-0"><strong>Phone:</strong><br><small>{{ $booking->ph_number }}</small></p>
                        </div>
                    </div>

                    <!-- Price Breakdown -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-calculator"></i> Price Breakdown</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <td><strong>Room Rent:</strong></td>
                                        <td class="text-right">${{ number_format($booking->room_rent, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Extra Bed:</strong></td>
                                        <td class="text-right">${{ number_format($booking->extra_bed, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Service Charge (10%):</strong></td>
                                        <td class="text-right text-info">${{ number_format($booking->service_charge, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>VAT (10%):</strong></td>
                                        <td class="text-right text-info">${{ number_format($booking->vat, 2) }}</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td><h6 class="text-success mb-0"><strong>Total Price:</strong></h6></td>
                                        <td class="text-right"><h6 class="text-success mb-0"><strong>${{ number_format($booking->total_price, 2) }}</strong></h6></td>
                                    </tr>
                                    <tr class="bg-light">
                                        <td><strong>Number of Nights:</strong></td>
                                        <td class="text-right"><strong><span id="nights-count">0</span> nights</span></td>
                                    </tr>
                                    <tr class="bg-light">
                                        <td><strong>Per Night Rate:</strong></td>
                                        <td class="text-right"><strong>$<span id="per-night-rate">0.00</span></strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Invoice Information -->
                <div class="col-lg-4">
                    <div class="card mb-3 shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-file-invoice-dollar"></i> Invoice</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-2"><strong>Invoice #:</strong><br><span class="badge badge-success">{{ $invoice->invoice_number }}</span></p>
                            <p class="mb-2"><strong>Date:</strong><br><small>{{ $invoice->invoice_date }}</small></p>
                            <p class="mb-2"><strong>Due Date:</strong><br><small>{{ $invoice->due_date }}</small></p>
                            <hr class="my-2">
                            <table class="table table-sm table-borderless">
                                <tbody>
                                    <tr>
                                        <td><strong>Total:</strong></td>
                                        <td class="text-right"><span class="badge badge-primary">{{ $invoice->currency }} {{ number_format($invoice->total_amount, 2) }}</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Paid:</strong></td>
                                        <td class="text-right"><span class="badge badge-info">{{ $invoice->currency }} {{ number_format($invoice->paid_amount, 2) }}</span></td>
                                    </tr>
                                    <tr class="border-top">
                                        <td><h6 class="text-warning mb-0"><strong>Balance Due:</strong></h6></td>
                                        <td class="text-right"><h6 class="text-warning mb-0"><strong>{{ $invoice->currency }} {{ number_format($invoice->balance, 2) }}</strong></h6></td>
                                    </tr>
                                </tbody>
                            </table>
                            <hr class="my-2">
                            <p class="mb-0"><strong>Status:</strong>
                                @if($invoice->invoice_status == 'paid')
                                    <span class="badge badge-success">✓ Paid</span>
                                @elseif($invoice->invoice_status == 'partial')
                                    <span class="badge badge-warning">⚠ Partial</span>
                                @else
                                    <span class="badge badge-danger">✗ Pending</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- QR Code -->
                @if ($bakongQr)
                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-qrcode"></i> Bakong/ABA QR Code</h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="mb-3 p-2 bg-light rounded" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                {!! $bakongQr !!}
                            </div>
                            <p class="text-muted mb-2"><small><i class="fas fa-info-circle"></i> Scan with ABA Wing, Bakong, or any Khmer payment app</small></p>
                            <div class="alert alert-info mb-2">
                                <strong>Amount:</strong><br>
                                {{ $invoice->currency }} {{ number_format($invoice->balance, 2) }}
                            </div>
                            <hr>
                            <h6 class="mb-2"><strong>Payment Steps:</strong></h6>
                            <ol class="text-left" style="font-size: 13px;">
                                <li>Open payment app</li>
                                <li>Scan QR code</li>
                                <li>Verify amount</li>
                                <li>Confirm payment</li>
                                <li>Save transaction code</li>
                            </ol>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Payment Form -->
            <form action="{{ route('payments.store') }}" method="POST" class="mt-4">
                @csrf

                <input type="hidden" name="invoice_id" value="{{ $invoice->_id }}">
                <input type="hidden" name="booking_id" value="{{ $invoice->booking_id }}">
                <input type="hidden" name="customer_id" value="{{ $invoice->customer_id }}">

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-credit-card"></i> Record Payment</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="payment_date">Payment Date <span class="text-danger">*</span></label>
                                    <input type="datetime-local" id="payment_date" name="payment_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="daily_rate">Daily Rate <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text daily-symbol">$</span>
                                        </div>
                                        <input type="number" id="daily_rate" step="0.01" name="daily_rate" class="form-control" placeholder="Per night cost" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">/night</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="amount">Amount <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="currency-symbol">$</span>
                                        </div>
                                        <input type="number" id="amount" step="0.01" name="amount" class="form-control" value="{{ $invoice->balance }}" required readonly>
                                    </div>
                                    <small class="form-text text-muted"><i class="fas fa-info-circle"></i> Auto-calculated</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="currency">Currency <span class="text-danger">*</span></label>
                                    <select id="currency" name="currency" class="form-control" required>
                                        <option value="USD" {{ $invoice->currency == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                        <option value="KHR" {{ $invoice->currency == 'KHR' ? 'selected' : '' }}>KHR - Khmer Riel</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="alert alert-info mb-3">
                                    <strong><i class="fas fa-calculator"></i> Payment Calculation:</strong><br>
                                    <small>Number of Nights: <span id="calc-nights" class="badge badge-info">0</span> &nbsp; × &nbsp; Daily Rate: <span id="calc-rate" class="badge badge-info">$0.00</span> &nbsp; = &nbsp; <strong class="text-primary">Total: <span id="calc-total" class="badge badge-success">$0.00</span></strong></small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="payment_method">Payment Method <span class="text-danger">*</span></label>
                                    <select id="payment_method" name="payment_method" class="form-control" required>
                                        <option value="">-- Select Method --</option>
                                        <option value="cash">💵 Cash</option>
                                        <option value="credit_card">💳 Credit Card</option>
                                        <option value="bakong">🏧 Bakong QR</option>
                                        <option value="aba">🏦 ABA Wing</option>
                                        <option value="bank_transfer">🏛️ Bank Transfer</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 d-none" id="transaction_box">
                                <div class="form-group">
                                    <label for="transaction_code">Transaction Code</label>
                                    <input type="text" id="transaction_code" name="transaction_code" class="form-control" placeholder="e.g., 12345678901">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="received_by">Received By</label>
                                    <select id="received_by" name="received_by" class="form-control">
                                        <option value="">-- Select Staff --</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->_id }}">
                                                {{ $user->name ?? ($user->first_name . ' ' . $user->last_name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="note">Note / Reference</label>
                                    <textarea id="note" name="note" class="form-control" rows="1" placeholder="e.g., Payment for room booking..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light">
                        <button type="submit" class="btn btn-success btn-lg rounded-0">
                            <i class="fas fa-save"></i> Save Payment
                        </button>
                        <a href="{{ route('form/allbooking') }}" class="btn btn-secondary btn-lg rounded-0">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </div>
            </form>

        @else
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle"></i> <strong>No Invoice Selected</strong><br>
                Please select a booking to process payment.
                <a href="{{ route('form/allbooking') }}" class="alert-link">View Bookings</a>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    let numberOfNights = 0;

    // Parse booking dates and calculate nights
    function calculateNightsAndRate() {
        @if($booking)
            const arrivalStr = '{{ $booking->arrival_date }}';
            const departureStr = '{{ $booking->depature_date }}';
            const totalPrice = {{ $booking->total_price }};
            
            // Parse dates from d/m/Y format
            const [arrivalDay, arrivalMonth, arrivalYear] = arrivalStr.split('/');
            const [deptDay, deptMonth, deptYear] = departureStr.split('/');
            
            const arrival = new Date(arrivalYear, arrivalMonth - 1, arrivalDay);
            const departure = new Date(deptYear, deptMonth - 1, deptDay);
            
            // Calculate number of nights
            numberOfNights = Math.ceil((departure - arrival) / (1000 * 60 * 60 * 24));
            const perNightRate = numberOfNights > 0 ? (totalPrice / numberOfNights) : totalPrice;
            
            $('#nights-count').text(numberOfNights);
            $('#per-night-rate').text(perNightRate.toFixed(2));
            
            // Set daily rate field to calculated per-night rate
            $('#daily_rate').val(perNightRate.toFixed(2));
            
            // Update calculation display
            updateCalculation();
        @endif
    }

    // Update the payment amount calculation display
    function updateCalculation() {
        const dailyRate = parseFloat($('#daily_rate').val()) || 0;
        const calculatedAmount = numberOfNights * dailyRate;
        
        $('#calc-nights').text(numberOfNights);
        $('#calc-rate').text('$' + dailyRate.toFixed(2));
        $('#calc-total').text('$' + calculatedAmount.toFixed(2));
        
        // Update the amount field
        $('#amount').val(calculatedAmount.toFixed(2));
    }

    // Calculate on page load
    calculateNightsAndRate();

    // Update calculation when daily rate changes
    $('#daily_rate').on('input', function() {
        updateCalculation();
    });

    // Update currency symbol
    $('#currency').on('change', function() {
        const symbol = this.value === 'USD' ? '$' : '៛';
        $('#currency-symbol').text(symbol);
        $('.daily-symbol').text(symbol);
    });

    // Show/hide transaction code field based on payment method
    $('#payment_method').on('change', function() {
    const method = this.value;
    if (['bakong', 'aba', 'bank_transfer'].includes(method)) {
        $('#transaction_box').removeClass('d-none');
        $('input[name="transaction_code"]').attr('required', true);
    } else {
        $('#transaction_box').addClass('d-none');
        $('input[name="transaction_code"]').removeAttr('required').val('');
    }
});

    // Form validation
    $('form').on('submit', function(e) {
        @if($invoice)
            const amount = parseFloat($('#amount').val());
            const balance = {{ $invoice->balance }};

            if (amount > balance) {
                e.preventDefault();
                alert('Payment amount cannot exceed balance of $' + balance.toFixed(2));
                return false;
            }

            if (amount <= 0) {
                e.preventDefault();
                alert('Please enter a valid payment amount');
                return false;
            }
        @else
            alert('Please select a booking to process payment');
            e.preventDefault();
            return false;
        @endif
    });
});
</script>
@endsection

<!-- Date Calculation Modal -->
@if($booking)
<div class="modal fade" id="dateCalculationModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-calculator"></i> Payment Calculation</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="card-title"><i class="fas fa-sign-in-alt"></i> Check-in Date</h6>
                                <h4 class="text-info">
                                    @try
                                        {{ \Carbon\Carbon::createFromFormat('d/m/Y', $booking->arrival_date)->format('d M, Y') }}
                                    @catch
                                        {{ $booking->arrival_date }}
                                    @endtry
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="card-title"><i class="fas fa-sign-out-alt"></i> Check-out Date</h6>
                                <h4 class="text-info">
                                    @try
                                        {{ \Carbon\Carbon::createFromFormat('d/m/Y', $booking->depature_date)->format('d M, Y') }}
                                    @catch
                                        {{ $booking->depature_date }}
                                    @endtry
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="card border-info">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-4"><i class="fas fa-money-bill-wave"></i> Payment Calculation</h5>
                        
                        <table class="table table-lg">
                            <tbody>
                                <tr>
                                    <td class="text-right"><h6><strong>Number of Nights:</strong></h6></td>
                                    <td class="text-center"><span class="badge badge-primary" style="font-size: 16px; padding: 10px;">{{ $daysCount }}</span></td>
                                </tr>
                                <tr>
                                    <td class="text-right"><h6><strong>Total Price per Night:</strong></h6></td>
                                    <td class="text-center"><span class="badge badge-info" style="font-size: 16px; padding: 10px;">${{ number_format($booking->total_price / max($daysCount, 1), 2) }}</span></td>
                                </tr>
                                <tr class="border-top border-bottom">
                                    <td class="text-right"><h6><strong>Calculation:</strong></h6></td>
                                    <td class="text-center">
                                        <span class="badge badge-primary">{{ $daysCount }}</span> nights 
                                        × 
                                        <span class="badge badge-info">${{ number_format($booking->total_price / max($daysCount, 1), 2) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-right"><h4 class="text-success mb-0"><strong>Total Payment:</strong></h4></td>
                                    <td class="text-center">
                                        <h4 class="text-success mb-0">
                                            <strong>
                                                <span class="badge badge-success" style="font-size: 20px; padding: 12px;">
                                                    ${{ number_format($booking->total_price, 2) }}
                                                </span>
                                            </strong>
                                        </h4>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="alert alert-info mt-3 mb-0">
                    <i class="fas fa-info-circle"></i> <strong>Note:</strong> This is the calculated payment amount based on your stay duration.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif
