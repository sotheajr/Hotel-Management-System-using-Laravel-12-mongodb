@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title  mt-5"><i class="fas fa-receipt"></i> All Payments</h3>
                </div>
                <div class="col-auto float-right ml-auto">
                    <a href="{{ route('form/allbooking') }}" class="btn btn-primary btn-rounded mt-5">
                        <i class="fas fa-arrow-left"></i> Back to Bookings
                    </a>
                </div>
            </div>
        </div>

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

        <!-- Payments Table -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        @if($payments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Payment ID</th>
                                        <th>Booking</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payments as $payment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <span class="badge badge-primary">{{ substr($payment->_id, -8) }}</span>
                                        </td>
                                        <td>
                                            @if($payment->booking)
                                                <small>{{ $payment->booking->bkg_id ?? 'N/A' }}</small>
                                            @else
                                                <small>-</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($payment->booking && $payment->booking->customer)
                                                <small>{{ $payment->booking->customer->name ?? 'N/A' }}</small>
                                            @else
                                                <small>-</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-info">{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</span>
                                        </td>
                                        <td>
                                            @if($payment->payment_method == 'bakong')
                                                <span class="badge badge-success">🏧 Bakong</span>
                                            @elseif($payment->payment_method == 'aba')
                                                <span class="badge badge-success">🏦 ABA</span>
                                            @elseif($payment->payment_method == 'credit_card')
                                                <span class="badge badge-warning">💳 Card</span>
                                            @elseif($payment->payment_method == 'cash')
                                                <span class="badge badge-secondary">💵 Cash</span>
                                            @elseif($payment->payment_method == 'bank_transfer')
                                                <span class="badge badge-info">🏛️ Transfer</span>
                                            @else
                                                <span class="badge badge-light">{{ ucfirst($payment->payment_method) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>
                                                @try
                                                    {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M, Y H:i') }}
                                                @catch
                                                    {{ $payment->payment_date }}
                                                @endtry
                                            </small>
                                        </td>
                                        <td>
                                            @if($payment->payment_status == 'completed')
                                                <span class="badge badge-success">✓ Completed</span>
                                            @elseif($payment->payment_status == 'pending')
                                                <span class="badge badge-warning">⏳ Pending</span>
                                            @else
                                                <span class="badge badge-secondary">{{ ucfirst($payment->payment_status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('payments.show', $payment->_id) }}" class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('payments.edit', $payment->_id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal" data-payment-id="{{ $payment->_id }}" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-inbox" style="font-size: 48px; color: #ccc;"></i>
                                <h5 class="mt-3 text-muted">No payments found</h5>
                                <p class="text-muted">Start by creating a new payment from the bookings page.</p>
                                <a href="{{ route('form/allbooking') }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-arrow-left"></i> Go to Bookings
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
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
                <p class="text-muted"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Payment</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
$(document).ready(function() {
    // Initialize DataTable only if not already initialized
    var table = $('.datatable');
    if (!table.DataTable) {
        table.DataTable({
            "order": [[6, 'desc']],
            "pageLength": 25,
            "columnDefs": [
                {"orderable": false, "targets": 8}
            ]
        });
    } else if (!$.fn.DataTable.isDataTable(table)) {
        table.DataTable({
            "order": [[6, 'desc']],
            "pageLength": 25,
            "columnDefs": [
                {"orderable": false, "targets": 8}
            ]
        });
    }

    // Delete modal handler
    $('#deleteModal').on('show.bs.modal', function(e) {
        var paymentId = $(e.relatedTarget).data('payment-id');
        var deleteForm = $('#deleteForm');
        deleteForm.attr('action', '/payments/delete/' + paymentId);
    });
});
</script>
@endsection
