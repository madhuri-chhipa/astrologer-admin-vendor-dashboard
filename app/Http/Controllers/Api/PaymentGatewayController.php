<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        // Fetch only active gateways
        $gateways = PaymentGateway::where('status', 1)
            ->select('id', 'name', 'slug', 'provider', 'mode')
            ->orderBy('name', 'asc')
            ->get();
        return response()->json([
            'success' => true,
            'data' => $gateways,
        ]);
    }
}
