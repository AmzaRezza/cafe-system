<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
//customer - Place a new order (Create)
//  create
    public function createOrder(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'customer') {
            return redirect('/')->withErrors(['auth' => 'Only customers can place orders.']);
        }

        $incomingFields = $request->validate([
            'menu_item' => 'required|max:100',
            'quantity' => 'required|integer|min:1|max:50',
            'order_type' => 'required|in:Dine In,Takeaway',
            'notes' => 'nullable|max:255',
        ]);

        $order = Order::create([
            'user_id' => auth()->id(),
            'menu_item' => strip_tags($incomingFields['menu_item']),
            'quantity' => $incomingFields['quantity'],
            'order_type' => $incomingFields['order_type'],
            'unit_price' => 0.00,
            'total_price' => 0.00,
            'status' => 'Pending',
            'notes' => $incomingFields['notes'] ? strip_tags($incomingFields['notes']) : null,
            'notification_message' => 'Order placed (' . $incomingFields['order_type'] . ')! Waiting for staff to calculate price and prepare your food.',
        ]);

        return redirect('/')->with('success', 'Order #' . $order->id . ' (' . $order->order_type . ') submitted!');
    }

// staff - output screen to calculate price and update status
// this is outpu/visual
    public function showProcessScreen(Order $order)
    {
        if (!auth()->check() || auth()->user()->role !== 'staff') {
            return redirect('/')->withErrors(['auth' => 'Unauthorized access. Staff only.']);
        }

        return view('process-order', ['order' => $order]);
    }

// staff - calculate total price and update status
// this is function
    public function updateOrder(Order $order, Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'staff') {
            return redirect('/')->withErrors(['auth' => 'Unauthorized access. Staff only.']);
        }

        $incomingFields = $request->validate([
            'unit_price' => 'required|numeric|min:0.10',
            'status' => 'required|in:Pending,Preparing,Finish',
        ]);

        $calculatedTotal = $order->quantity * $incomingFields['unit_price'];

        if ($incomingFields['status'] === 'Finish') {
            $notification = 'Order #' . $order->id . ' (' . $order->menu_item . ') is FINISHED and ready for pickup! Total: RM ' . number_format($calculatedTotal, 2);
        } elseif ($incomingFields['status'] === 'Preparing') {
            $notification = 'Order #' . $order->id . ' (' . $order->menu_item . ') is now PREPARING in the kitchen. Total: RM ' . number_format($calculatedTotal, 2);
        } else {
            $notification = 'Order #' . $order->id . ' price calculated: RM ' . number_format($calculatedTotal, 2) . ' (Status: Pending).';
        }

        $order->update([
            'unit_price' => $incomingFields['unit_price'],
            'total_price' => $calculatedTotal,
            'status' => $incomingFields['status'],
            'notification_message' => $notification,
        ]);

        return redirect('/')->with('success', 'Order #' . $order->id . ' updated and customer notified!');
    }

// customer - cancel a pending order
// function
    public function cancelOrder(Order $order)
    {
        if (!auth()->check() || auth()->user()->id !== $order->user_id) {
            return redirect('/')->withErrors(['auth' => 'You can only cancel your own orders.']);
        }

        if ($order->status !== 'Pending') {
            return redirect('/')->withErrors(['cancel' => 'Order #' . $order->id . ' cannot be cancelled because it is already ' . $order->status . '.']);
        }

        $order->delete();

        return redirect('/')->with('success', 'Order #' . $order->id . ' has been cancelled.');
    }
}
