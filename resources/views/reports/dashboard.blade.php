{{-- <pre>{{ var_dump($monthlyData) }}</pre> --}}
@extends('layouts.main')
@section('title', 'sales Page')
@section('content')
      <!-- Main Content -->
        <div class="main-content">
            <section class="section">
            <div class="row ">
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <div class="card">
                    <div class="card-statistic-4">
                    <div class="align-items-center justify-content-between">
                        <div class="row ">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                            <div class="card-content">
                            <h5 class="font-15">Today Profit</h5>
                            {{-- <h2 class="mb-3 font-18">{{ number_format($profit, 2) }}</h2> --}}
                            <p class="mb-0"><span class="col-green">10%</span> Increase</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                            <div class="banner-img">
                            <img src="{{asset('static/assets/img/banner/1.png')}}" alt="">
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <div class="card">
                    <div class="card-statistic-4">
                    <div class="align-items-center justify-content-between">
                        <div class="row ">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                            <div class="card-content">
                            <h5 class="font-15"> Total COST</h5>
                            {{-- <h2 class="mb-3 font-18">{{number_format($totalCost, 2)}}</h2> --}}
                            <p class="mb-0"><span class="col-orange">09%</span> Decrease</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                            <div class="banner-img">
                            <img src="{{asset('static/assets/img/banner/2.png')}}" alt="">
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <div class="card">
                    <div class="card-statistic-4">
                    <div class="align-items-center justify-content-between">
                        <div class="row ">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                            <div class="card-content">
                            <h5 class="font-15">New Project</h5>
                            <h2 class="mb-3 font-18">128</h2>
                            <p class="mb-0"><span class="col-green">18%</span>
                                Increase</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                            <div class="banner-img">
                            <img src="{{asset('static/assets/img/banner/3.png')}}" alt="">
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <div class="card">
                    <div class="card-statistic-4">
                    <div class="align-items-center justify-content-between">
                        <div class="row ">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                            <div class="card-content">
                            <h5 class="font-15">Revenue</h5>
                            <h2 class="mb-3 font-18">$48,697</h2>
                            <p class="mb-0"><span class="col-green">42%</span> Increase</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                            <div class="banner-img">
                            <img src="{{asset('static/assets/img/banner/4.png')}}" alt="">
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-sm-12 col-lg-12">
                <div class="card ">
                    <div class="card-header">
                    <h4>Revenue chart</h4>
                    </div>
                    <div class="card-body">
                    <div class="row">
                        <div class="col-lg-9">
                        <div id="yearlyChart"></div>
                        <div class="row mb-0">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                            <div class="list-inline text-center">
                                <div class="list-inline-item p-r-30"><i data-feather="arrow-up-circle"
                                    class="col-green"></i>
                                <h5 class="m-b-0">$675</h5>
                                <p class="text-muted font-14 m-b-0">Weekly Earnings</p>
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                            <div class="list-inline text-center">
                                <div class="list-inline-item p-r-30"><i data-feather="arrow-down-circle"
                                    class="col-orange"></i>
                                <h5 class="m-b-0">$1,587</h5>
                                <p class="text-muted font-14 m-b-0">Monthly Earnings</p>
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                            <div class="list-inline text-center">
                                <div class="list-inline-item p-r-30"><i data-feather="arrow-up-circle"
                                    class="col-green"></i>
                                <h5 class="mb-0 m-b-0">$45,965</h5>
                                <p class="text-muted font-14 m-b-0">Yearly Earnings</p>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                        
                    </div>
                    </div>
                </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-sm-12 col-lg-12">
                <div class="card ">
                    <div class="card-header">
                    <h4>Revenue chart</h4>
                    </div>
                    <div class="card-body">
                    <div class="row">
                        <div class="col-lg-9">
                        <div id="dailyChart"></div>
                        <div class="row mb-0">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                            <div class="list-inline text-center">
                                <div class="list-inline-item p-r-30"><i data-feather="arrow-up-circle"
                                    class="col-green"></i>
                                <h5 class="m-b-0">$675</h5>
                                <p class="text-muted font-14 m-b-0">Weekly Earnings</p>
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                            <div class="list-inline text-center">
                                <div class="list-inline-item p-r-30"><i data-feather="arrow-down-circle"
                                    class="col-orange"></i>
                                <h5 class="m-b-0">$1,587</h5>
                                <p class="text-muted font-14 m-b-0">Monthly Earnings</p>
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                            <div class="list-inline text-center">
                                <div class="list-inline-item p-r-30"><i data-feather="arrow-up-circle"
                                    class="col-green"></i>
                                <h5 class="mb-0 m-b-0">$45,965</h5>
                                <p class="text-muted font-14 m-b-0">Yearly Earnings</p>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                        
                    </div>
                    </div>
                </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-sm-12 col-lg-6">
                <div class="card">
                    <div class="card-header">
                    <h4>Chart</h4>
                    </div>
                    <div class="card-body">
                    <div id="weeklyChart" class="chartsh"></div>
                    </div>
                </div>
                </div>
                <div class="col-12 col-sm-12 col-lg-6">
                <div class="card">
                    <div class="card-header">
                    <h4>Chartv</h4>
                    </div>
                    <div class="card-body">
                    <div class="summary">
                        <div class="summary-chart active" data-tab-group="summary-tab" id="summary-chart">
                        <div id="monthlyChart" class="chartsh"></div>
                        </div>
                        <div data-tab-group="summary-tab" id="summary-text">
                        </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>

            </section>
          @include('partials.settingSidebar')
        </div>
@endsection
<script>
    const weeklySales = @json($weeklySales);
    const weeklyLabels = weeklySales.map(sale => sale.day);
    const weeklyData = weeklySales.map(sale => sale.total_sales);

    var options = {
        chart: {
            type: 'line',
            height: 300
        },
        series: [{
            name: 'Weekly Sales',
            data: weeklyData
        }],
        xaxis: {
            categories: weeklyLabels,
            title: {
                text: 'Day of the Week'
            }
        },
        yaxis: {
            title: {
                text: 'Sales (TSh)'
            }
        },
        title: {
            text: 'Sales This Week',
            align: 'center'
        }
    };

     var chart = new ApexCharts(document.querySelector("#weeklyChart"), options);
    chart.render();
</script>
<script>
const dailySales = @json($dailySales);
const dailyLabels = dailySales.map(s => `${s.hour}:00`);
const dailyData = dailySales.map(s => s.total_sales);

var dailyChart = {
    chart: {
        type: 'bar',
        height: 250
    },
    series: [{
        name: 'Hourly Sales (TSh)',
        data: dailyData
    }],
    xaxis: {
        categories: dailyLabels,
        title: {
            text: 'Hour of Day'
        }
    },
    yaxis: {
        title: {
            text: 'Sales (TSh)'
        }
    },
    title: {
        text: 'Sales for Today by Hour',
        align: 'center'
    },
    stroke: {
        curve: 'smooth'
    }
};
new ApexCharts(document.querySelector("#dailyChart"), dailyChart).render();
</script>



<script>
const weeklySales = @json($weeklySales);
const weekOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

// Sort data in correct weekday order
weeklySales.sort((a, b) => weekOrder.indexOf(a.day) - weekOrder.indexOf(b.day));

const weeklyLabels = weeklySales.map(s => s.day);
const weeklyData = weeklySales.map(s => s.total_sales);

const weeklyChart = {
    chart: { type: 'bar', height: 250 },
    series: [{ name: 'Daily Sales (TSh)', data: weeklyData }],
    xaxis: { categories: weeklyLabels, title: { text: 'Day of Week' } },
    yaxis: { title: { text: 'Sales (TSh)' } },
    title: { text: 'Sales This Week by Day', align: 'center' },
    plotOptions: { bar: { borderRadius: 4 } }
};
new ApexCharts(document.querySelector("#weeklyChart"), weeklyChart).render();
</script>

<script>
const yearlySales = @json($yearlySales);
const yearlyLabels = yearlySales.map(s => s.month);
const yearlyData = yearlySales.map(s => s.total_sales);

const yearlyChart = {
    chart: { type: 'line', height: 250 },
    series: [{ name: 'Monthly Sales (TSh)', data: yearlyData }],
    xaxis: { categories: yearlyLabels, title: { text: 'Month' } },
    yaxis: { title: { text: 'Sales (TSh)' } },
    title: { text: 'Sales This Year by Month', align: 'center' },
    stroke: { curve: 'smooth' }
};
new ApexCharts(document.querySelector("#yearlyChart"), yearlyChart).render();
</script>

<script>
const monthlySales = @json($monthlySales);
const monthlyLabels = monthlySales.map(s => `Week ${s.week}`);
const monthlyData = monthlySales.map(s => s.total_sales);

const monthlyChart = {
    chart: { type: 'area', height: 250 },
    series: [{ name: 'Weekly Sales (TSh)', data: monthlyData }],
    xaxis: { categories: monthlyLabels, title: { text: 'Week Number' } },
    yaxis: { title: { text: 'Sales (TSh)' } },
    title: { text: 'Sales This Month by Week', align: 'center' },
    stroke: { curve: 'smooth' }
};
new ApexCharts(document.querySelector("#monthlyChart"), monthlyChart).render();
</script>