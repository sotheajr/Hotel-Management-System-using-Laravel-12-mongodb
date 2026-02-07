<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use App\Services\KHQRService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use MongoDB\BSON\ObjectId;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentTransactionMail;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

class PaymentController extends Controller
{
    protected KHQRService $khqrService;
    protected TelegramService $telegramService;

    public function __construct(KHQRService $khqrService, TelegramService $telegramService)
    {
        $this->khqrService = $khqrService;
        $this->telegramService = $telegramService;
    }

    // ===========================
    // LIST PAYMENTS
    // ===========================
    public function index(): View
    {
        $payments = Payment::with('booking', 'invoice', 'customer')
            ->orderByDesc('payment_date')
            ->get();

        return view('payments.index', compact('payments'));
    }

    // ===========================
    // SHOW PAYMENT
    // ===========================
    public function show($paymentId): View
    {
        $payment = Payment::with('booking', 'invoice', 'customer')
            ->where('_id', new ObjectId($paymentId))
            ->firstOrFail();

        $bakongQr = $this->generateBakongQR($payment);

        return view('payments.show', compact('payment', 'bakongQr'));
    }

    // ===========================
    // CREATE PAYMENT FORM
    // ===========================
    public function create($bookingId = null): View
    {
        $booking = null;
        $invoice = null;
        $bakongQr = null;
        $daysCount = 1;

        if ($bookingId) {
            $booking = Booking::where('_id', new ObjectId($bookingId))->firstOrFail();

            if ($booking->arrival_date && $booking->depature_date) {
                $arrival = Carbon::createFromFormat('d/m/Y', $booking->arrival_date);
                $departure = Carbon::createFromFormat('d/m/Y', $booking->depature_date);

                $daysCount = max($arrival->diffInDays($departure), 1);
            }

            $invoice = Invoice::firstOrCreate(
                ['booking_id' => $booking->_id],
                [
                    'customer_id' => $booking->customer_id,
                    'invoice_number' => 'INV-' . strtoupper(uniqid()),
                    'invoice_date' => now()->format('Y-m-d'),
                    'due_date' => now()->addDays(7)->format('Y-m-d'),
                    'total_amount' => $booking->total_price ?? 0,
                    'paid_amount' => 0,
                    'balance' => $booking->total_price ?? 0,
                    'currency' => 'USD',
                    'invoice_status' => 'pending',
                ]
            );

            if ($invoice->balance > 0) {
                $bakongQr = $this->generateBakongQRFromInvoice($invoice);
            }
        }

        $users = User::all();

        return view('payments.create', compact('booking', 'invoice', 'bakongQr', 'users', 'daysCount'));
    }

    // ===========================
    // STORE PAYMENT
    // ===========================
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'booking_id' => 'nullable|string',
    //         'invoice_id' => 'nullable|string',
    //         'customer_id' => 'nullable|string',
    //         'email' => 'required|email',
    //         'payment_date' => 'required',
    //         'amount' => 'required|numeric|min:0.01',
    //         'payment_method' => 'required',
    //         'currency' => 'required',
    //     ]);

    //     $payment = Payment::create([
    //         'booking_id' => $validated['booking_id'] ? new ObjectId($validated['booking_id']) : null,
    //         'invoice_id' => $validated['invoice_id'] ? new ObjectId($validated['invoice_id']) : null,
    //         'customer_id' => $validated['customer_id'] ? new ObjectId($validated['customer_id']) : null,
    //         'payment_date' => $validated['payment_date'],
    //         'amount' => $validated['amount'],
    //         'currency' => $validated['currency'],
    //         'payment_method' => $validated['payment_method'],
    //         'transaction_code' => strtoupper(uniqid('TXN')),
    //         'payment_status' => 'completed',
    //     ]);

    //     // Update invoice
    //     $invoice = null;
    //     if ($validated['invoice_id']) {
    //         $invoice = Invoice::where('_id', new ObjectId($validated['invoice_id']))->first();
    //         if ($invoice) {
    //             $invoice->paid_amount += $validated['amount'];
    //             $invoice->balance = max(0, $invoice->total_amount - $invoice->paid_amount);
    //             $invoice->invoice_status = $invoice->balance <= 0 ? 'paid' : 'partial';
    //             $invoice->save();
    //         }
    //     }

    //     // Send Email
    //     try {
    //         Mail::to($validated['email'])->send(
    //             new PaymentTransactionMail(
    //                 'Customer',
    //                 $payment->amount,
    //                 $payment->currency,
    //                 $payment->transaction_code,
    //                 $invoice->invoice_number ?? 'N/A'
    //             )
    //         );
    //     } catch (\Exception $e) {}

    //     return redirect()->back()->with('success', 'Payment successful');
    // }
   public function store(Request $request, TelegramService $telegram)
{
    $request->validate([
        'invoice_id' => 'required',
        'booking_id' => 'required',
        'customer_id' => 'required',
        'amount' => 'required|numeric|min:0.01',
        'payment_method' => 'required',
    ]);

    $payment = new Payment();
    $payment->invoice_id   = new ObjectId($request->invoice_id);
    $payment->booking_id   = new ObjectId($request->booking_id);
    $payment->customer_id  = new ObjectId($request->customer_id);

    $payment->amount           = (float) $request->amount;
    $payment->currency         = 'USD';
    $payment->payment_method   = $request->payment_method;
    $payment->transaction_code = $request->transaction_code ?? strtoupper(uniqid('TXN'));
    $payment->received_by      = $request->received_by;
    $payment->note             = $request->note;

    $payment->payment_status = 'completed';
    $payment->payment_date   = now();

    $payment->save();

    // Telegram Notify
    $message = "💳 New Payment Recorded\n"
             . "Amount: {$payment->amount} {$payment->currency}\n"
             . "Method: {$payment->payment_method}\n"
             . "TXN: {$payment->transaction_code}";
    $telegram->sendMessage($message);

    return redirect()->route('form/allbooking')
        ->with('success', 'Payment recorded successfully!');
}

    // ===========================
    // EDIT PAYMENT FORM
    // ===========================
    public function edit($paymentId): View
    {
        $payment = Payment::where('_id', new ObjectId($paymentId))->firstOrFail();
        $bakongQr = $this->generateBakongQR($payment);
        $users = User::all();

        return view('payments.edit', compact('payment', 'bakongQr', 'users'));
    }

    // ===========================
    // UPDATE PAYMENT
    // ===========================
    public function update(Request $request, $paymentId)
    {
        $payment = Payment::where('_id', new ObjectId($paymentId))->firstOrFail();

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required',
            'payment_date' => 'required',
        ]);

        $payment->update([
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'payment_date' => $validated['payment_date'],
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully');
    }

    // ===========================
    // DELETE PAYMENT
    // ===========================
    public function destroy($paymentId)
    {
        $payment = Payment::where('_id', new ObjectId($paymentId))->firstOrFail();
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully');
    }

    // ===========================
    // Helper: Generate QR from Payment
    // ===========================
    protected function generateBakongQR(Payment $payment): ?string
    {
        if ($payment->payment_method !== 'bakong' || !$payment->invoice_id) return null;

        $invoice = Invoice::where('_id', $payment->invoice_id)->first();
        if (!$invoice) return null;

        try {
            $qrResult = $this->khqrService->generateMerchantQR([
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'bill_number' => $invoice->invoice_number,
                'store_label' => 'HMS Hotel',
                'terminal_label' => 'Payment',
            ]);

            if (isset($qrResult['data']['qr'])) {
                return QrCode::format('svg')->size(250)->margin(1)->generate($qrResult['data']['qr']);
            }
        } catch (\Exception $e) {}

        return null;
    }

    // Helper: Generate QR from Invoice
    protected function generateBakongQRFromInvoice(Invoice $invoice): ?string
    {
        try {
            $qrResult = $this->khqrService->generateMerchantQR([
                'amount' => $invoice->balance,
                'currency' => $invoice->currency,
                'bill_number' => $invoice->invoice_number,
                'store_label' => 'HMS Hotel',
                'terminal_label' => 'Payment',
            ]);

            if (isset($qrResult['data']['qr'])) {
                return QrCode::format('svg')->size(250)->margin(1)->generate($qrResult['data']['qr']);
            }
        } catch (\Exception $e) {}

        return null;
    }
}
