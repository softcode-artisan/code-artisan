<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Category;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function sale()
    {
        // $products = Product::get();
        $categories = Category::all();

        // return view('agronomist.sales', compact('products', 'categories'));

        $sales = Sale::with('items.product','user')->latest()->get();
        return view('agronomist.sales', compact('sales' , 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        if(Auth::user()->role === 'agronomist'){
          return view('agronomist.create',  compact('categories'));
        }else{
          return view('user.create',  compact('categories'));
        }
    }

    /**
     * Store a newly created resource in storage.
     */


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.category_id' => 'required|exists:categories,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'message' => 'Validation error'
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Create the Sale
            $sale = Sale::create([
                'user_id' => auth()->id(),
                'subtotal' => collect($request->items)->sum(fn ($item) => $item['price'] * $item['quantity']),
                'total' => $request->total
            ]);

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);

                // Check if enough stock
                if ($product->quantity < $item['quantity']) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 400,
                        'message' => "Insufficient stock for product: {$product->name}."
                    ]);
                }

                // Create SaleItem
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'category_id' => $item['category_id'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity']
                ]);

                // Reduce product stock
                $product->decrement('quantity', $item['quantity']);
            }

            DB::commit();

            return response()->json(['status' => 200, 'message' => 'Sale recorded successfully.']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }


    public function mySales()
    {
        $categories = Category::all();
        $sales = Sale::with(['items.product.category'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('user.my-sales', compact('sales','categories'));
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        //
    }

}
