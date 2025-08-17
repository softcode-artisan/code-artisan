<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AgronomistController extends Controller
{
   public function index() {
    $products = Product::count();
    $categories = Category::count();
    $users = User::count();

    $today = Carbon::today();
    $startOfWeek = Carbon::now()->startOfWeek();
    $startOfMonth = Carbon::now()->startOfMonth();
    $startOfYear = Carbon::now()->startOfYear();

    $todaySales = DB::table('sales')->whereDate('created_at', $today)->sum('total');

    $weeklySale = DB::table('sales')
        ->whereBetween('created_at', [$startOfWeek, Carbon::now()->endOfWeek()])
        ->sum('total');

    $monthlySale = DB::table('sales')
        ->whereMonth('created_at', Carbon::now()->month)
        ->whereYear('created_at', Carbon::now()->year)
        ->sum('total');

    $yearlySale = DB::table('sales')->whereYear('created_at', Carbon::now()->year)->sum('total');
    $totalSales = DB::table('sales')->sum('total');

    // Daily (Hourly)
    $dailySales = DB::table('sales')
        ->selectRaw('HOUR(created_at) as hour, SUM(total) as total_sales')
        ->whereDate('created_at', $today)
        ->groupBy('hour')
        ->orderBy('hour')
        ->get();

    // This week (Daily)
    $weeklySales = DB::table('sales')
        ->selectRaw('DAYNAME(created_at) as day, SUM(total) as total_sales')
        ->whereBetween('created_at', [$startOfWeek, Carbon::now()->endOfWeek()])
        ->groupBy('day')
        ->orderByRaw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")
        ->get();

    // This month (Weekly)
    $monthlySales = DB::table('sales')
        ->selectRaw('WEEK(created_at) as week, CONCAT("Week ", WEEK(created_at)) as label, SUM(total) as total_sales')
        ->whereMonth('created_at', Carbon::now()->month)
        ->groupBy('week', 'label')
        ->orderBy('week')
        ->get();


    $outOfStockProducts = Product::where('quantity', 0)->pluck('product');

   
    return view('agronomist.index', compact(
        'products', 'categories', 'todaySales', 'weeklySale', 'monthlySale', 'yearlySale', 'totalSales',
        'dailySales', 'monthlySales', 'users','outOfStockProducts',
        'weeklySales',
    ));
}



    public function dashboard()
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        $startOfYear = Carbon::now()->startOfYear();
        // Today (Hourly)
        $hourlySales = DB::table('sales')
            ->selectRaw('HOUR(created_at) as hour, SUM(total) as total_sales')
            ->whereDate('created_at', Carbon::today())
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();


        // Daily - Hourly sales
            $dailySales = DB::table('sales')
                ->selectRaw('HOUR(created_at) as hour, SUM(total) as total_sales')
                ->whereDate('created_at', $today)
                ->groupBy('hour')
                ->orderBy('hour')
                ->get();

        // This week (Daily)
        $weeklySales = DB::table('sales')
            ->selectRaw('DAYNAME(created_at) as day, SUM(total) as total_sales')
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->groupBy('day')
            ->orderByRaw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")
            ->get();

        // This month (Weekly)
        $monthlySales = DB::table('sales')
            ->selectRaw('WEEK(created_at) as week, CONCAT("Week ", WEEK(created_at)) as label, SUM(total) as total_sales')
            ->whereMonth('created_at', Carbon::now()->month)
            ->groupBy('week', 'label')
            ->orderBy('week')
            ->get();

        // This year (Monthly)
        $yearlySales = DB::table('sales')
            ->selectRaw('MONTHNAME(created_at) as month, SUM(total) as total_sales')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->orderByRaw('MONTH(created_at)')
            ->get();

        return view('agronomist.index', compact(
            'weeklySales',
            'monthlySales',
            'yearlySales',
            'dailySales'
        ));
    }
}

