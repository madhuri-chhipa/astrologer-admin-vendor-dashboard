<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class WishlistController extends Controller
{
    public function index()
    {
        return view('wishlists.list');
    }

    public function getWishlistsData(Request $request)
    {
        $query = Wishlist::with(['user', 'product'])
        // 🔍 USER SEARCH
        ->when($request->user, function ($q, $v) {
            $q->whereHas('user', function ($q) use ($v) {
                $q->where('first_name', 'like', "%$v%")
                  ->orWhere('email', 'like', "%$v%")
                  ->orWhere('phone_number', 'like', "%$v%");
            });
        })

        // 🔍 PRODUCT SEARCH
        ->when($request->product, function ($q, $v) {
            $q->whereHas('product', function ($q) use ($v) {
                $q->where('name', 'like', "%$v%")
                  ->orWhere('sku', 'like', "%$v%")
                  ->orWhere('slug', 'like', "%$v%");
            });
        })

        // 📅 DATE RANGE
        ->when($request->from_date, fn ($q, $v) =>
            $q->whereDate('created_at', '>=', $v)
        )
        ->when($request->to_date, fn ($q, $v) =>
            $q->whereDate('created_at', '<=', $v)
        );

        return DataTables::of($query)
        ->addIndexColumn()

        // 👤 USER COLUMN
        ->addColumn('user_info', function ($w) {
            if (!$w->user) return '-';

            return '<strong>'.$w->user->first_name.'</strong><br>
                    <small>'.$w->user->email.'</small><br>
                    <small>'.$w->user->phone_number.'</small>';
        })

        // 📦 PRODUCT COLUMN
        ->addColumn('product_info', function ($w) {
            if (!$w->product) return '-';
            return '<strong>'.$w->product->name.'</strong><br>
                    <small>SKU: '.$w->product->sku.'</small><br>
                    <small>Slug: '.$w->product->slug.'</small>';
        })

        ->editColumn('created_at', fn ($w) =>
            $w->created_at->format('d/m/Y')
        )

        ->rawColumns(['user_info', 'product_info'])
        ->toJson();
    }
}
