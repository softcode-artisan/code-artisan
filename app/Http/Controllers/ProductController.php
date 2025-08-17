<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ProductController extends Controller
{
    public function product(){
        $products = Product::get();
        $categories = Category::all();
        $outOfStockProducts = Product::where('quantity', 0)->pluck('product');

        return view('agronomist.products', compact('products', 'categories','outOfStockProducts'));
    }

    public function store(Request $request){

        $request->validate([
            'product' => 'required|string',
            'category_id'=> 'required|string',
            'price'=> 'required|string',
            'brand'=> 'required|string',
            'quantity'=> 'required|string',
            'expiry_date'=> 'required|string',
            'description'=> 'required|string',
       ]);

        $product = new Product();
        $product->product = $request->product;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->brand = $request->brand;
        $product->expiry_date = $request->expiry_date;
        $product->description = $request->description;
        
        $product->save();

        return response()->json([
            'status' => 200,
            'message' => 'Product added successfully!'
        ]);
    }

    public function getProduct($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    } 

    public function getProductInfo($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return response()->json([
            'price' => $product->price,
            'available_quantity' => $product->quantity
        ]);
    }


       public function updateProduct(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            '_category_id'   => 'required|numeric',
            '_price'   => 'required|numeric',
            '_product'   => 'required|string',
            '_quantity'   => 'required|numeric',
            '_brand'   => 'required|string',
            '_description'  => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors()
            ], 422);
        }

        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'product not found'], 404);
        }

        $product->product   = $request->_product;
        $product->price   = $request->_price;
        $product->quantity   = $request->_quantity;
        $product->brand   = $request->_brand;
        $product->expiry_date   = $request->_expiry_date;
        $product->category_id   = $request->_category_id;
        $product->description  = $request->_description;
        $product->save();

        return response()->json([
            'status' => 200,
            'message' => 'product updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        $product->delete();

        return response()->json(['status' => 200, 'message' => 'Product deleted successfully.']);
    }

    public function getByCategory($id)
    {
        $products = Product::where('category_id', $id)->get(['id', 'product', 'price', 'quantity']);
        return response()->json($products);
    }

    public function topSaleProduct(Request $request)
    {

        $topSelling = SaleItem::select('product_id', DB::raw('SUM(subtotal) as total_revenue'),DB::raw('SUM(quantity) as quantity'))
        ->groupBy('product_id')
        ->with('product') // assuming you have a `product()` relationship
        ->orderByDesc('total_revenue')
        ->take(10) // chukua bidhaa 10 zilizouza sana
        ->get();


        return view('agronomist.top-sale', compact('topSelling'));
    }


    
    public function expiredProducts()
    {

        $expiredProducts = Product::whereDate('expiry_date', '<', Carbon::today())->get();
        return view('agronomist.expired', compact('expiredProducts'));
    }
    


}