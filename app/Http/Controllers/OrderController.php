<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rice;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $riceItems = Rice::all();
        $orders = Order::with('rice')->latest()->get();
        return view('orders.index', compact('riceItems', 'orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rice_id' => 'required|exists:rice,id',
            'quantity' => 'required|numeric|min:1',
        ]);

        $rice = Rice::findOrFail($request->rice_id);
        $totalAmount = $rice->price_per_kg * $request->quantity;

        Order::create([
            'rice_id' => $request->rice_id,
            'quantity' => $request->quantity,
            'total_amount' => $totalAmount,
            'status' => 'Pending', // Match this with your Blade filter
        ]);

        return redirect()->route('orders.index')->with('success', 'Order created successfully!');
    }

    // NEW METHOD: Handles status updates and inventory deduction
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $rice = Rice::findOrFail($order->rice_id);
        $newStatus = $request->status;

        // Logic: Trigger payment record and stock deduction only when status becomes 'Paid'
        if ($newStatus == 'Paid' && $order->status != 'Paid') {

            // Validate stock availability [cite: 101]
            if ($rice->stock >= $order->quantity) {
                // 1. Automatically deduct stock from inventory [cite: 101]
                $rice->decrement('stock', $order->quantity);

                // 2. Create the payment record to reflect in Payment History [cite: 97, 98]
                Payment::create([
                    'order_id' => $order->id,
                    'amount_paid' => $order->total_amount, // Auto-computed total [cite: 77]
                    'payment_method' => 'Cash', // Standard method used by Min-jee [cite: 35, 52]
                    'status' => 'Full'  // Marking as Full payment [cite: 98]
                ]);

            } else {
                return back()->with('error', "Insufficient stock in inventory!");
            }
        }

        $order->status = $newStatus;
        $order->save();

        return back()->with('success', 'Status updated and payment recorded successfully!');
    }
}
