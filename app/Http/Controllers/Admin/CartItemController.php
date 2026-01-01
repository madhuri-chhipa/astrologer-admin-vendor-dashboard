<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Astrologer;
use App\Models\CartItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class CartItemController extends Controller
{
    public function index()
    {
        $cartitems = CartItem::with(['user'])->latest()->paginate(10);
        return view('cartitems.list', compact('cartitems'));
    }

    public function getCartItemsData(Request $request)
    {
        $query = CartItem::with(['user', 'product'])
        // 🔍 USER SEARCH (name / email / mobile)
        ->when($request->user, function ($q, $v) {
            $q->whereHas('user', function ($q) use ($v) {
                $q->where('first_name', 'like', "%$v%")
                  ->orWhere('email', 'like', "%$v%")
                  ->orWhere('mobile', 'like', "%$v%");
            });
        })

        // 🔍 PRODUCT SEARCH (name / sku / slug)
        ->when($request->product, function ($q, $v) {
            $q->whereHas('product', function ($q) use ($v) {
                $q->where('name', 'like', "%$v%")
                  ->orWhere('sku', 'like', "%$v%")
                  ->orWhere('slug', 'like', "%$v%");
            });
        })

        // 📅 DATE RANGE (created_at)
        ->when($request->from_date, fn ($q, $v) =>
            $q->whereDate('created_at', '>=', $v)
        )
        ->when($request->to_date, fn ($q, $v) =>
            $q->whereDate('created_at', '<=', $v)
        );

        return DataTables::of($query)
        ->addIndexColumn()

        // 👤 USER INFO
        ->addColumn('user_info', function ($c) {
            if (!$c->user) return 'Guest';

            return '<strong>'.$c->user->first_name.'</strong><br>
                    <small>'.$c->user->email.'</small><br>
                    <small>'.$c->user->mobile.'</small>';
        })

        // 📦 PRODUCT INFO
        ->addColumn('product_info', function ($c) {
            if (!$c->product) return '-';

            return '<strong>'.$c->product->name.'</strong><br>
                    <small>SKU: '.$c->product->sku.'</small>';
        })

        // 🔢 QTY
        ->editColumn('quantity', fn ($c) => $c->quantity)

        // 💰 PRICE
        ->editColumn('price', fn ($c) => '₹'.number_format($c->price, 2))

        // 💰 TOTAL
        ->editColumn('total', fn ($c) => '₹'.number_format($c->total, 2))

        // 🕒 CREATED
        ->editColumn('created_at', fn ($c) =>
            $c->created_at->format('d/m/Y H:i')
        )

        // ⚙ ACTIONS
        ->addColumn('actions', function ($c) {
            return '
                <button class="btn btn-sm btn-danger delete-cartitem"
                        data-id="'.$c->id.'">
                    <i class="fa fa-trash"></i>
                </button>
            ';
        })

        ->rawColumns(['user_info', 'product_info', 'actions'])
        ->toJson();
    }
}
