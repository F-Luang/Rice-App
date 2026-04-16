<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function process(Order $order)
    {
        Payment::create([
            'order_id' => $order->id,
            'amount_paid' => $order->total_amount,
            'payment_method' => 'Cash',
        ]);

        $order->update(['status' => 'Paid']);

        return redirect()->route('payments.index')->with('success', 'Payment processed successfully!');
    }

    public function history()
    {
        $payments = Payment::with('order.rice')->latest()->get();
        
        // Dashboard/History Statistics
        $totalRevenue = $payments->sum('amount_paid');
        $totalTransactions = $payments->count();

        return view('payments.index', compact('payments', 'totalRevenue', 'totalTransactions'));
    }
}