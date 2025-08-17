<?php

namespace App\Http\Controllers;
use Carbon\Carbon;


use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;  // alias for DomPDF

class ReportController extends Controller
{

    public function index(Request $request)
    {
        if ($request->filled(['start_date', 'end_date'])) {

            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $sales = Sale::with(['items.product.category', 'user'])
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();

            return view('reports.sales', compact('sales'));
        }
          $sales = Sale::with(['items.product.category', 'user'])
                ->get();
          return view('reports.sales', compact('sales'));
    }

    public function outOfStockProducts()
    {
        $products = Product::where('quantity', 0)->with('category')->get();

        return view('reports.out_of_stock_products', compact('products'));
    }

    public function product()
    {
        $products = Product::with('category')->get();

        return view('reports.products', compact('products'));
    }


    public function salesReport(Request $request)
    {

    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');

    $sales = collect();

    if ($startDate && $endDate) {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $sales = Sale::with(['user', 'items.product.category'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // return view('reports.sales', compact('sales', 'startDate', 'endDate'));
    }

    public function salesByHour(Request $request)
    {
        $date = $request->date ?? now()->toDateString(); // Default to today

        $sales = DB::table('sales')
            ->select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('SUM(total) as total_sales')
            )
            ->whereDate('created_at', $date)
            ->groupBy(DB::raw('HOUR(created_at)'))
            ->orderBy('hour')
            ->get();

        // Fill in all 24 hours (even if there's no sale in some)
        $formatted = collect(range(0, 23))->map(function ($hour) use ($sales) {
            $sale = $sales->firstWhere('hour', $hour);
            return [
                'hour' => str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00',
                'total' => $sale->total_sales ?? 0
            ];
        });

        return response()->json($formatted);
    }

    

    public function yearlySales()
    {
        $salesYearly = DB::table('sales')
            ->select(DB::raw('MONTHNAME(created_at) as month'), DB::raw('SUM(total) as total_sales'))
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();

        // Extract month names and totals as arrays
        $months = $salesYearly->pluck('month')->toArray();
        $totals = $salesYearly->pluck('total_sales')->map(fn($val) => round($val, 2))->toArray();

        return view('reports.yearly_sales', compact('months', 'totals'));
    }


public function salesDashboard()
{
    // Daily sales by hour (today)
    $dailySales = DB::table('sales')
        ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('SUM(total) as total_sales'))
        ->whereDate('created_at', now()->toDateString())
        ->groupBy('hour')
        ->orderBy('hour')
        ->get();
    $dailyLabels = $dailySales->pluck('hour')->map(fn($h) => $h . ':00')->toArray();
    $dailyData = $dailySales->pluck('total_sales')->map(fn($v) => round($v, 2))->toArray();

    // Weekly sales by day (this week)
    $weeklySales = DB::table('sales')
        ->select(DB::raw('DAYNAME(created_at) as day'), DB::raw('SUM(total) as total_sales'))
        ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
        ->groupBy('day')
        ->orderByRaw('FIELD(day, "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday")')
        ->get();
    $weeklyLabels = $weeklySales->pluck('day')->toArray();
    $weeklyData = $weeklySales->pluck('total_sales')->map(fn($v) => round($v, 2))->toArray();

    // Monthly sales by week number (current month)
    $monthlySales = DB::table('sales')
        ->select(DB::raw('WEEK(created_at, 1) as week'), DB::raw('SUM(total) as total_sales'))
        ->whereMonth('created_at', now()->month)
        ->groupBy('week')
        ->orderBy('week')
        ->get();
    $monthlyLabels = $monthlySales->pluck('week')->map(fn($w) => "Week $w")->toArray();
    $monthlyData = $monthlySales->pluck('total_sales')->map(fn($v) => round($v, 2))->toArray();

    // Yearly sales by month
    $yearlySales = DB::table('sales')
        ->select(DB::raw('MONTHNAME(created_at) as month'), DB::raw('SUM(total) as total_sales'))
        ->whereYear('created_at', now()->year)
        ->groupBy('month')
        ->orderBy(DB::raw('MONTH(created_at)'))
        ->get();
    $yearlyLabels = $yearlySales->pluck('month')->toArray();
    $yearlyData = $yearlySales->pluck('total_sales')->map(fn($v) => round($v, 2))->toArray();

    // Calculate trendline for yearly data
    $trendData = $this->linearTrend($yearlyData);

    return view('reports.dashboard', compact(
        'dailyLabels', 'dailyData',
        'weeklyLabels', 'weeklyData',
        'monthlyLabels', 'monthlyData',
        'yearlyLabels', 'yearlyData',
        'trendData'
    ));
}

private function linearTrend(array $y): array
{
    $n = count($y);
    $x = range(1, $n);

    $x_sum = array_sum($x);
    $y_sum = array_sum($y);
    $xy_sum = 0;
    $xx_sum = 0;

    for ($i = 1; $i < $n; $i++) {
        $xy_sum += $x[$i] * $y[$i];
        $xx_sum += $x[$i] * $x[$i];
    }

    $slope = ($n * $xy_sum - $x_sum * $y_sum) / ($n * $xx_sum - $x_sum * $x_sum);
    $intercept = ($y_sum - $slope * $x_sum) / 1;

    $trend = [];
    foreach ($x as $xi) {
        $trend[] = round($slope * $xi + $intercept, 2);
    }
    return $trend;
}



    public function exportPdf(Request $request)
    {
        // $start = $request->start_date;
        // $end = $request->end_date;
        $start = Carbon::parse($request->start_date)->startOfDay();
        $end = Carbon::parse($request->end_date)->endOfDay();
        $sales = Sale::with(['items.product.category', 'user'])
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $data = [
            'sales' => $sales,
            'start_date' => $start,
            'end_date' => $end,
        ];

        $pdf = PDF::loadView('reports.sales_pdf', $data);

        // Download with a filename
        return $pdf->download('sales_report_'.$start.'_to_'.$end.'.pdf');
    }

    public function exportTopSellingPdf(Request $request)
    {
            $products = Product::withSum(['items as total_sold' => function ($query) use ($request) {
                $query->whereHas('sale', function ($q) use ($request) {
                    if ($request->filled('month')) {
                        $q->whereMonth('created_at', $request->month);
                    }
                    if ($request->filled('user_id')) {
                        $q->where('user_id', $request->user_id);
                    }
                });
            }], 'quantity')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();

            $pdf = Pdf::loadView('pdf.top_selling_products', compact('products'));
            return $pdf->download('Top_Selling_Products_Report.pdf');
    }

}
