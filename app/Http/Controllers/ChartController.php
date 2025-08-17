<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ChartController extends Controller
{
    public function topProduct(Request $request)
    {
        $categories = Category::get();
        $users = User::get();

        return view('charts.index',compact('categories','users'));
    }
    public function topSellingChart(Request $request)
    {
        $query = Product::withSum(['items as total_sold' => function ($q) use ($request) {
            $q->whereHas('sale', function ($q2) use ($request) {
                if ($request->filled('month')) {
                    $q2->whereMonth('created_at', $request->month);
                }
                if ($request->filled('user_id')) {
                    $q2->where('user_id', $request->user_id);
                }
            });

            if ($request->filled('category_id')) {
                $q->whereHas('product.category', function ($q3) use ($request) {
                    $q3->where('id', $request->category_id);
                });
            }
        }], 'quantity')
        ->orderByDesc('total_sold')
        ->take(10)
        ->get();

        return response()->json($query);
    }

}
