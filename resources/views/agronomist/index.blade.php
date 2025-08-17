{{-- <pre>{{ var_dump($weeklySales) }}</pre> --}}
@include('partials.header')
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
       @include('partials.navbar')
        @include('agronomist.include.sidebar')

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
                                <h5 class="font-15"> Total Categories</h5>
                                <h2 class="mb-3 font-18">{{ $categories}}</h2>
                                {{-- <p class="mb-0"><span class="col-orange">09%</span> Decrease</p> --}}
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
                                <h5 class="font-15">Total Product</h5>
                                <h2 class="mb-3 font-15">TZS {{$products}}</h2>
                                {{-- <p class="mb-0"><span class="col-green">10%</span> Increase</p> --}}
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
                                <h5 class="font-15">Total Users</h5>
                                <h2 class="mb-3 font-15">TZS {{ $users}} </h2>
                                {{-- <p class="mb-0"><span class="col-green">18%</span>Increase</p> --}}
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
                                <h5 class="font-15">Total sales</h5>
                                <h2 class="mb-3 font-15">TZS {{ number_format($totalSales, 2) }}</h2>
                                {{-- <p class="mb-0"><span class="col-green">42%</span> Increase</p> --}}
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
                            <h4>Sales chart</h4>
                        </div>
                        <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12">
                            <div id="yearlySalesChart"></div>
                            <div class="row mb-0">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                <div class="list-inline text-center">
                                    <div class="list-inline-item p-r-30"><i data-feather="arrow-down-circle"
                                        class="col-green"></i>
                                    <h5 class="m-b-0">TZS {{ number_format($todaySales, 2) }}</h5>
                                        <p class="text-muted font-14 m-b-0">Today Sales</p>
                                    </div>
                                </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                <div class="list-inline text-center">
                                    <div class="list-inline-item p-r-30"><i data-feather="arrow-down-circle"
                                        class="col-green"></i>
                                    <h5 class="m-b-0">TZS {{ number_format($weeklySale, 2) }}</h5>
                                    <p class="text-muted font-14 m-b-0">Weekly Sales</p>
                                    </div>
                                </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                <div class="list-inline text-center">
                                    <div class="list-inline-item p-r-30"><i data-feather="arrow-down-circle"
                                        class="col-green"></i>
                                    <h5 class="m-b-0">TZS {{ number_format($monthlySale, 2) }}</h5>
                                    <p class="text-muted font-14 m-b-0">Monthly Sales</p>
                                    </div>
                                </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                <div class="list-inline text-center">
                                    <div class="list-inline-item p-r-30"><i data-feather="arrow-down-circle"
                                        class="col-green"></i>
                                    <h5 class="mb-0 m-b-0">TZS {{ number_format($yearlySale, 2) }}</h5>
                                    <p class="text-muted font-14 m-b-0">Yearly Sales</p>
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
                            <h4>Day Sales chart</h4>
                            <input type="date" id="salesDay" class="#" value="{{ \Carbon\Carbon::now()->toDateString() }}">
                        </div>
                        <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-lg-12">
                               <canvas id="dailyChart" height="100"></canvas>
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
                        <div id="monthlyChart" class="chartsh"></div>
                        </div>
                    </div>
                    </div>
                    <div class="col-12 col-sm-12 col-lg-6">
                    <div class="card">
                        <div class="card-header">
                        <h4>Chart</h4>
                        </div>
                        <div class="card-body">
                        <div class="summary">
                            <div class="summary-chart active" data-tab-group="summary-tab" id="summary-chart">
                            <div id="weeklyChart" style="min-height: 364px;"class="chartsh"></div>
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

            @include('partials.footer')
        </div>
  </div>

@include('partials.feater')
<script>
    $(document).ready(function () {
        @if(isset($outOfStockProducts) && count($outOfStockProducts))
            @foreach($outOfStockProducts as $product)
                toastr.error("Product '{{ $product }}' is out of stock!", "Stock Alert", {
                    timeOut: 6000,
                    progressBar: true,
                    closeButton: true,
                });
            @endforeach
        @endif
    });
</script>


<script>
    function loadHourlySales(date) {
        $.ajax({
            url: "{{ url('/sales-by-hour') }}",
            data: { date: date },
            success: function(data) {
                const labels = data.map(item => item.hour);
                const totals = data.map(item => item.total);

                new Chart(document.getElementById('dailyChart'), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Total Sales (TZS)',
                            data: totals,
                            backgroundColor: '#4e73df'
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: value => value.toLocaleString() + ' TZS'
                                }
                            }
                        }
                    }
                });
            }
        });
    }

    // Load today's sales initially
    const defaultDate = document.getElementById('salesDay').value;
    loadHourlySales(defaultDate);

    // Reload chart when user picks another day
    document.getElementById('salesDay').addEventListener('change', function () {
        loadHourlySales(this.value);
    });
</script>

<!-- Weekly Sales (Daily) -->
<script>
 fetch('/weekly-sales')
        .then(response => response.json())
        .then(weeklySales => {
     var options = {
        chart: {
            height: 330,
            type: 'line',
        },
        plotOptions: {
            bar: {
                dataLabels: {
                    position: 'top', // top, center, bottom
                },
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function (val) {
                return val + "";
            },
            offsetY: 20,
            style: {
                fontSize: '12px',
                colors: ["#9aa0ac"]
            }
        },
        series: [{
            name: 'Sales (TZS)',
            data: weeklySales
        }],
        xaxis: {
            categories: ["Sun","Mon", "Tue", "Wed", "Thur", "Fri", "Sat"],
            position: 'buttom',
            labels: {
                offsetY: -18,
                style: {
                    colors: '#9aa0ac',
                }
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            },
            crosshairs: {
                fill: {
                    type: 'gradient',
                    gradient: {
                        colorFrom: '#D8E3F0',
                        colorTo: '#BED1E6',
                        stops: [0, 100],
                        opacityFrom: 0.4,
                        opacityTo: 0.5,
                    }
                }
            },
            tooltip: {
                enabled: true,
                offsetY: -35,

            }
        },
        fill: {
            gradient: {
                shade: 'light',
                type: "horizontal",
                shadeIntensity: 0.25,
                gradientToColors: undefined,
                inverseColors: true,
                opacityFrom: 1,
                opacityTo: 1,
                stops: [50, 0, 100, 100]
            },
        },
        yaxis: {
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false,
            },
            labels: {
                show: false,
                formatter: function (val) {
                    return val + "";
                }
            }

        },
        title: {
            text: 'Weekly Sales Chart',
            floating: true,
            offsetY: 320,
            align: 'center',
            style: {
                color: '#9aa0ac'
            }
        },
    }

            var chart = new ApexCharts(document.querySelector("#weeklyChart"), options);
            chart.render();
    });
// </script>

{{-- <!-- Monthly Sales (by Week) -->--}}
<script>
const monthlySales = @json($monthlySales);
const monthlyLabels = monthlySales.map(s => `Week ${s.week}`);
const monthlyData = monthlySales.map(s => s.total_sales);

new ApexCharts(document.querySelector("#monthlyChart"), {
    chart: {
        type: 'line',
        height: 330
    },
    series: [{
        name: 'Weekly Sales (TSh)',
        data: monthlyData
    }],
    xaxis: {
        categories: monthlyLabels,
        title: { text: 'Week Number' }
    },
    yaxis: {
        title: { text: 'Sales (TSh)' }
    },
    title: {
        text: 'Sales This Month',
        align: 'center'
    },
    colors: ['#FF9800']
}).render();
</script> 


<script>

    fetch('/yearly-sales-data')
        .then(response => response.json())
        .then(salesData => {
            var options = {
                chart: {
                    height: 250,
                    type: "line",
                    shadow: {
                        enabled: true,
                        color: "#000",
                        top: 18,
                        left: 7,
                        blur: 10,
                        opacity: 1
                    },
                    toolbar: {
                        show: false
                    }
                },
                colors: ["#786BED"],
                dataLabels: {
                    enabled: true
                },
                stroke: {
                    curve: "smooth"
                },
                series: [{
                    name: "Sales - {{ date('Y') }}",
                    data: salesData
                }],
                grid: {
                    borderColor: "#e7e7e7",
                    row: {
                        colors: ["#f3f3f3", "transparent"],
                        opacity: 0.0
                    }
                },
                markers: {
                    size: 6
                },
                xaxis: {
                    categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                    labels: {
                        style: {
                            colors: "#9aa0ac"
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: "Sales (TZS)"
                    },
                    labels: {
                        style: {
                            color: "#9aa0ac"
                        }
                    }
                },
                legend: {
                    position: "top",
                    horizontalAlign: "right",
                    floating: true,
                    offsetY: -25,
                    offsetX: -5
                }
            };

            var chart = new ApexCharts(document.querySelector("#yearlySalesChart"), options);
            chart.render();
    });



</script>

