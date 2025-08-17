<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
    use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function getYearlySalesData()
    {
        $sales = DB::table('sales')
            ->selectRaw('MONTH(created_at) as month, SUM(total) as total')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

         // Prepare data with 12 months default
        $monthlySales = array_fill(1, 12, 0);
        foreach ($sales as $sale) {
            $monthlySales[(int)$sale->month] = (float)$sale->total;
        }

        return response()->json(array_values($monthlySales)); 
    }
    public function dailySalesData()
    {
        $sales = Sale::selectRaw('HOUR(created_at) as hour, SUM(total) as total')
            ->whereDate('created_at', today())
            ->groupBy('hour')
            ->pluck('total', 'hour');

        $hourlySales = [];
        for ($i = 0; $i < 24; $i++) {
            $hourlySales[] = $sales[$i] ?? 0;
        }

        return response()->json($hourlySales);
    }


    public function weeklySalesData()
    {
        $sales = Sale::selectRaw('DAYOFWEEK(created_at) as day, SUM(total) as total')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->groupBy('day')
            ->pluck('total', 'day');

        // $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $weeklySales = [];

        for ($i = 1; $i <= 7; $i++) {
            $weeklySales[] = $sales[$i] ?? 0;
        }

        return response()->json($weeklySales);
    }


    public function getTodaySalesData()
    {
        $today = Carbon::today();

        $sales = DB::table('sales')
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('SUM(total) as total'))
            ->whereDate('created_at', $today)
            ->groupBy(DB::raw('HOUR(created_at)'))
            ->orderBy('hour')
            ->get();

        $formatted = collect(range(0, 23))->map(function ($hour) use ($sales) {
            $sale = $sales->firstWhere('hour', $hour);
            return [
                'hour' => str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00',
                'total' => $sale ? (float) $sale->total : 0,
            ];
        });

        return response()->json($formatted);
    }

    // public function index()
    // {
        // // Get profit from sales_item
        // $profit = DB::table('sale_items')
        //     ->join('products', 'sale_items.product_id', '=', 'products.id')
        //     ->select(DB::raw('SUM((sale_items.price - products.cost_price) * sale_items.quantity) as total_profit'))
        //     ->value('total_profit');

        // $totalCost = DB::table('sale_items')
        // ->join('products', 'sale_items.product_id', '=', 'products.id')
        // ->select(DB::raw('SUM(sale_items.quantity * products.cost_price) as total_cost'))
        // ->value('total_cost');    
    //     return view('reports/dashboard', compact('profit','totalCost'));
    // }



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

    // return view('agronomist.index', compact(
    //     'weeklySales',
    //     'monthlySales',
    //     'yearlySales',
    //     'dailySales'
    // ));
}

}
