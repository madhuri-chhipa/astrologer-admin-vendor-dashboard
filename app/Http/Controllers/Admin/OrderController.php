<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentGateway;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class OrderController extends Controller
{
    // ✅ List all orders with filters
    public function index(Request $request)
    {
        return view('orders.list');
    }

    public function getOrdersData(Request $request)
    {
        $query = Order::query()
            ->when($request->order_id, fn($q,$v) =>
                $q->where('order_id','like',"%$v%")
            )
            ->when($request->customer_name, function ($q) use ($request) {
                $q->whereHas('user', function ($u) use ($request) {
                    $u->where('first_name', 'like', '%'.$request->customer_name.'%');
                });
            })
            ->when($request->status, fn($q,$v) =>
                $q->where('status',$v)
            )
            ->when($request->payment, fn($q,$v) =>
                $q->where('payment_status',$v)
            )
            ->when($request->from_date, fn($q,$v) =>
                $q->whereDate('order_date','>=',$v)
            )
            ->when($request->to_date, fn($q,$v) =>
                $q->whereDate('order_date','<=',$v)
            );

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('customer', fn($o) =>
                optional($o->user)->first_name ?? '-'
            )
            ->editColumn('status', fn($o) =>
                '<span class="badge bg-info">'.ucfirst($o->status).'</span>'
            )
            ->editColumn('created_at', fn ($p) =>
                $p->created_at->format('d M Y')
            )
            ->editColumn('payment_status', fn($o) =>
                '<span class="badge bg-'.($o->payment_status=='paid'?'success':'danger').'">'
                .ucfirst($o->payment_status).
                '</span>'
            )
            ->editColumn('total_amount', fn($o) =>
                '₹'.number_format($o->total_amount,2)
            )

            ->editColumn('order_date', fn($o) =>
                \Carbon\Carbon::parse($o->order_date)->format('d/m/Y')
            )

            ->addColumn('actions', fn($o) =>
                '<a href="'.route('orders.list',$o->id).'" class="btn btn-sm btn-primary">
                    <i class="fa fa-eye"></i>
                </a>
                <a href="javascript:void(0)" 
                    class="text-danger delete-category"
                    data-id="'.$o->id.'">
                        <i class="fa fa-trash"></i>
                </a>'
            )

            ->rawColumns(['status','payment_status','actions'])
            ->toJson();
    }

    // ✅ Show create order form
    public function create()
    {
        $users = User::all();
        $products = Product::all();
        $gateways = PaymentGateway::where('status', 1)
            ->select('id', 'name', 'slug', 'provider', 'mode')
            ->orderBy('name', 'asc')
            ->get();
        $shippingCharges = config('constant.shippingCharges');
        return view('orders.create', compact('users', 'products', 'shippingCharges', 'gateways'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'            => 'required|exists:users,id',
            'status'             => 'required|in:Pending,Processing,Shipped,Delivered,Cancelled,Refunded',
            'payment_status'     => 'required|in:Paid,Unpaid,Failed,COD',
            'amount'             => 'required|numeric|min:0',
            'billing_name'       => 'required|string|max:255',
            'billing_phone'      => 'required|string|max:20',
            'billing_street'     => 'required|string|max:255',
            'billing_city'       => 'required|string|max:100',
            'billing_pincode'    => 'required|string|max:20',
            'billing_state'      => 'required|string|max:100',
            'billing_country'    => 'required|string|max:100',
            'shipping_name'      => 'nullable|string|max:255',
            'shipping_phone'     => 'nullable|string|max:20',
            'shipping_street'    => 'nullable|string|max:255',
            'shipping_city'      => 'nullable|string|max:100',
            'shipping_pincode'   => 'nullable|string|max:20',
            'shipping_state'     => 'nullable|string|max:100',
            'shipping_country'   => 'nullable|string|max:100',
            'payment_method'     => 'required',
            'shipping_method'    => 'required|string|max:100',
            'shipping_charge'    => 'nullable|numeric|min:0',
            'tracking_number'    => 'nullable|string|max:150',
            'order_notes'        => 'nullable|string|max:1000',
            'discount'           => 'nullable|numeric|min:0',
            'total_amount'       => 'required|numeric|min:0',
            'products'           => 'required|json', // [{id:1, quantity:2}, ...]
        ]);

        // Decode products JSON
        $products = json_decode($validated['products'], true);
        if (!is_array($products) || empty($products)) {
            return back()->withErrors(['products' => 'Invalid product data format.']);
        }
        $validated['products'] = json_encode($products);
        // Generate unique Order ID
        $validated['order_id'] = 'ORD-' . strtoupper(uniqid());
        $validated['order_date'] = now();
        // Save the order
        Order::create($validated);
        return redirect()->route('orders.list')->with('success', 'Order created successfully.');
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
        $products = Product::all();
        $gateways = PaymentGateway::where('status', 1)
            ->select('id', 'name', 'slug', 'provider', 'mode')
            ->orderBy('name', 'asc')
            ->get();
        $shippingCharges = config('constant.shippingCharges');
        return view('orders.edit', compact('order', 'users', 'products', 'shippingCharges', 'gateways'));
    }
    // ✅ Store new order
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $validated = $request->validate([
            'user_id'            => 'required|exists:users,id',
            'status'             => 'required|in:Pending,Processing,Shipped,Delivered,Cancelled,Refunded',
            'payment_status'     => 'required|in:Paid,Unpaid,Failed,COD',
            'amount'             => 'required|numeric|min:0',
            'billing_name'       => 'required|string|max:255',
            'billing_phone'      => 'required|string|max:20',
            'billing_street'     => 'required|string|max:255',
            'billing_city'       => 'required|string|max:100',
            'billing_pincode'    => 'required|string|max:20',
            'billing_state'      => 'required|string|max:100',
            'billing_country'    => 'required|string|max:100',
            'shipping_name'      => 'nullable|string|max:255',
            'shipping_phone'     => 'nullable|string|max:20',
            'shipping_street'    => 'nullable|string|max:255',
            'shipping_city'      => 'nullable|string|max:100',
            'shipping_pincode'   => 'nullable|string|max:20',
            'shipping_state'     => 'nullable|string|max:100',
            'shipping_country'   => 'nullable|string|max:100',
            'discount'           => 'nullable|numeric|min:0',
            'total_amount'       => 'required|numeric|min:0',
            'payment_method'     => 'required',
            'shipping_method'    => 'required|string|max:100',
            'shipping_charge'    => 'nullable|numeric|min:0',
            'tracking_number'    => 'nullable|string|max:150',
            'order_notes'        => 'nullable|string|max:1000',
            'products'           => 'nullable|json',
        ]);
        // Decode products if provided
        if ($request->filled('products')) {
            $products = json_decode($validated['products'], true);
            if (!is_array($products)) {
                return back()->with('error', 'Invalid product data format.');
            }
            $validated['products'] = json_encode($products);
        }
        $order->update($validated);

        return redirect()->route('orders.list')->with('success', 'Order updated successfully.');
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
        Order::findOrFail($id)->delete();
        return response()->json([
            'status' => true,
            'message' => 'Order deleted successfully'
        ]);
    }
}
