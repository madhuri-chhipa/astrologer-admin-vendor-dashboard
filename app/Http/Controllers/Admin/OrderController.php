<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // ✅ List all orders with filters
    public function index(Request $request)
    {
        $query = Order::query()->with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('customer_name')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer_name . '%')
                    ->orWhere('email', 'like', '%' . $request->customer_name . '%');
            });
        }

        $orders = $query->orderBy('order_date', 'desc')->paginate(20);

        return view('orders.list', compact('orders'));
    }

    // ✅ Show create order form
    public function create()
    {
        $users = User::all();
        $products = Product::all();
        return view('orders.create', compact('users', 'products'));
    }

    // ✅ Store new order
    public function store(Request $request)
    {
        $request->validate([
            'user_id'         => 'nullable|exists:users,id',
            'total_amount'    => 'required|numeric|min:0',
            'billing_address' => 'required|string',
            'shipping_address' => 'required|string',
            'payment_method'  => 'required|in:Card,UPI,COD,Wallet',
            'status'          => 'required|in:Pending,Processing,Shipped,Delivered,Cancelled,Refunded',
            'payment_status'  => 'required|in:Paid,Unpaid,Failed,COD',
            'products'        => 'required|json', // JSON array: [{id:1, quantity:2}, ...]
        ]);

        // Decode products JSON from request
        $products = json_decode($request->products, true);

        $order = Order::create([
            'order_id'        => 'ORD-' . strtoupper(uniqid()),
            'user_id'         => $request->user_id,
            'status'          => $request->status,
            'payment_status'  => $request->payment_status,
            'total_amount'    => $request->total_amount,
            'products'        => json_encode($products), // Save products + quantities here
            'order_date'      => now(),
            'billing_address' => $request->billing_address,
            'shipping_address' => $request->shipping_address,
            'payment_method'  => $request->payment_method,
            'shipping_method' => $request->shipping_method,
            'tracking_number' => $request->tracking_number,
            'order_notes'     => $request->order_notes,
        ]);

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    // ✅ Show order details
    public function show($id)
    {
        $order = Order::with('user')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    // ✅ Show edit form
    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $users = User::all();
        return view('orders.edit', compact('order', 'users'));
    }

    // ✅ Update order
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'user_id'        => 'nullable|exists:users,id',
            'total_amount'   => 'required|numeric|min:0',
            'billing_address' => 'required|string',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:Card,UPI,COD,Wallet',
            'status'         => 'required|in:Pending,Processing,Shipped,Delivered,Cancelled,Refunded',
            'payment_status' => 'required|in:Paid,Unpaid,Failed,COD',
        ]);

        $order->update($request->all());

        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    // ✅ Update only status (quick action)
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => 'required|in:Pending,Processing,Shipped,Delivered,Cancelled,Refunded',
        ]);

        $order->status = $request->status;
        $order->save();

        // 🔔 Optional: send notification/email to user

        return redirect()->back()->with('success', 'Order status updated successfully.');
    }

    // ✅ Delete order
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }
}
