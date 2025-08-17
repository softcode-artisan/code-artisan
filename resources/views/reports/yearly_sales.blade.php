@extends('layouts.main')
@section('title', 'sales Page')

@section('content')
      <!-- Main Content -->
       <div class="main-content">
              <section class="section">
                <div class="section-body">
                  <div class="row">
                    <div class="col-12">
                      <div class="card">
                        <div class="card-header">
                          <div class="card-header">
                              <h4>Yearly Sales Report ({{ date('Y') }})</h4>
                              {{-- <div class="card-header-action">
                                  <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-plus"></i></a>
                              </div> --}}
                              <div class="card-header-action">
                                  <a href="{{url('sales/create')}}" class="btn btn-primary"><i class="fas fa-plus"></i></a>
                              </div>
                          </div>
                        </div>
                        <div class="card-body">
                         <div id="chart1"></div>
                        </div>
                        <div class="mb-5">
        <h4>Daily Sales by Hour ({{ date('Y-m-d') }})</h4>
        <div id="dailySalesChart"></div>
    </div>

    <!-- Weekly Sales (Bar Chart) -->
    <div class="mb-5">
        <h4>Weekly Sales by Day (This Week)</h4>
        <div id="weeklySalesChart"></div>
    </div>

    <!-- Monthly Sales (Line Chart) -->
    <div class="mb-5">
        <h4>Monthly Sales by Week ({{ date('F Y') }})</h4>
        <div id="monthlySalesChart"></div>
    </div>

    <!-- Yearly Sales (Line Chart with Trend) -->
    <div class="mb-5">
        <h4>Yearly Sales by Month ({{ date('Y') }})</h4>
        <div id="yearlySalesChart"></div>
    </div>
                      </div>
                    </div>
                  </div>
                </div>
              </section>
              @include('partials.settingSidebar')
          </div> 
 <script>
    // Daily Sales Bar Chart
    var dailyOptions = {
        chart: { height: 300, type: 'bar', toolbar: { show: false }},
        series: [{ name: 'Sales', data: @json($dailyData) }],
        xaxis: { categories: @json($dailyLabels), labels: { rotate: -45 } },
        dataLabels: { enabled: true },
        yaxis: { title: { text: 'Amount' }, min: 0 }
    };
    var dailyChart = new ApexCharts(document.querySelector('#dailySalesChart'), dailyOptions);
    dailyChart.render();

    // Weekly Sales Bar Chart
    var weeklyOptions = {
        chart: { height: 300, type: 'bar', toolbar: { show: false }},
        series: [{ name: 'Sales', data: @json($weeklyData) }],
        xaxis: { categories: @json($weeklyLabels) },
        dataLabels: { enabled: true },
        yaxis: { title: { text: 'Amount' }, min: 0 }
    };
    var weeklyChart = new ApexCharts(document.querySelector('#weeklySalesChart'), weeklyOptions);
    weeklyChart.render();

    // Monthly Sales Line Chart
    var monthlyOptions = {
        chart: { height: 300, type: 'line', toolbar: { show: false }},
        series: [{ name: 'Sales', data: @json($monthlyData) }],
        xaxis: { categories: @json($monthlyLabels) },
        dataLabels: { enabled: true },
        stroke: { curve: 'smooth' },
        yaxis: { title: { text: 'Amount' }, min: 0 }
    };
    var monthlyChart = new ApexCharts(document.querySelector('#monthlySalesChart'), monthlyOptions);
    monthlyChart.render();

    // Yearly Sales Line Chart with Trend
    var yearlyOptions = {
        chart: { height: 300, type: 'line', toolbar: { show: false }},
        series: [
            { name: 'Sales', data: @json($yearlyData) },
            { name: 'Trend Line', data: @json($trendData), strokeDashArray: 5, color: '#FF4560' }
        ],
        xaxis: { categories: @json($yearlyLabels) },
        dataLabels: { enabled: true },
        stroke: { curve: 'smooth', width: [3, 2] },
        yaxis: { title: { text: 'Amount' }, min: 0 }
    };
    var yearlyChart = new ApexCharts(document.querySelector('#yearlySalesChart'), yearlyOptions);
    yearlyChart.render();
</script>
@endsection
