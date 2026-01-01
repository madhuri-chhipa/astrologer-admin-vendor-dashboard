<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    // ✅ List all orders with filters
    public function index()
    {
        $gateways = PaymentGateway::latest()->paginate(10);
        return view('payment_gateways.index', compact('gateways'));
    }

    // Show create form
    public function create()
    {
        return view('payment_gateways.create');
    }

    // Store new gateway
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|max:100|unique:payment_gateways,slug',
            'provider' => 'nullable|string|max:100',
            'mode' => 'required|in:sandbox,live',
            'credentials' => 'nullable|json',
        ]);

        PaymentGateway::create([
            'name' => $request->name,
            'slug' => strtolower($request->slug),
            'provider' => $request->provider,
            'mode' => $request->mode,
            'credentials' => $request->credentials,
            'status' => 1,
        ]);

        return redirect()->route('payment_gateways.index')->with('success', 'Payment Gateway added successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $gateway = PaymentGateway::findOrFail($id);
        return view('payment_gateways.edit', compact('gateway'));
    }

    // Update gateway
    public function update(Request $request, $id)
    {
        $gateway = PaymentGateway::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|max:100|unique:payment_gateways,slug,' . $gateway->id,
            'provider' => 'nullable|string|max:100',
            'mode' => 'required|in:sandbox,live',
            'credentials' => 'nullable|json',
        ]);
        $gateway->update($request->only('name', 'slug', 'provider', 'mode', 'credentials', 'status'));

        return redirect()->route('payment_gateways.index')->with('success', 'Payment Gateway updated successfully.');
    }

    // Delete gateway
    public function destroy($id)
    {
        PaymentGateway::findOrFail($id)->delete();
        return response()->json([
            'status' => true,
            'message' => 'Payment Gateway deleted successfully'
        ]);
    }

    // Toggle Status (AJAX optional)
    public function toggleStatus($id)
    {
        $gateway = PaymentGateway::findOrFail($id);
        $gateway->status = !$gateway->status;
        $gateway->save();

        return response()->json(['status' => $gateway->status]);
    }
}
