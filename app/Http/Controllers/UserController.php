<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
     public function index(){
        // $products = Product::count();
        // $categories = Category::count();
        // $users = User::count();
        $totalSales = DB::table('sales')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->sum('total');

        return view('user.index',compact('totalSales'));
    }
}
