@include('partials.header')
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
       @include('partials.navbar')
        @include('agronomist.include.sidebar')

        <!-- Main Content -->
        <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row clearfix">
              <div class="col-12 col-sm-12 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Top selling  Products</h4>
                    {{-- <form id="filterForm">
                        <select class="form-contro"name="category_id">
                            <option value="">-- Category --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->category }}</option>
                            @endforeach
                        </select>

                        <select class="form-contro"name="month">
                            <option value="">-- Month --</option>
                            @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}">{{ \Carbon\Carbon::create()->month($i)->format('F') }}</option>
                            @endfor
                        </select>

                        <select class="form-contro"name="user_id">
                            <option value="">-- User --</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>

                        <button type="submit">Filter</button>
                    </form> --}}
                  </div>
                  <div class="card-body">
                    <div class="col-12 col-sm-12 col-lg-12">
                      <canvas id="topSellingChart" height="100"></canvas>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        @include('partials.settingSidebar')
    </div>
  </div>

@include('partials.feater')
{{-- @push('scripts')
  {{-- <script src="{{asset('static/assets/bundles/chartjs/chart.min.js')}}"></script> --}}
{{-- @endpush --}}
<script>
    function loadTopSellingChart(filters = {}) {
        $.ajax({
            url: "{{ url('products/top-selling') }}",
            data: filters,
            success: function (data) {
                const labels = data.map(p => p.product);
                const quantities = data.map(p => p.total_sold || 0);

                new Chart(document.getElementById('topSellingChart'), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Quantity Sold',
                            backgroundColor: '#4e73df',
                            data: quantities
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
        });
    }

    // Load chart on page load
    loadTopSellingChart();
</script>

<script>
    $('#filterForm').on('submit', function (e) {
        e.preventDefault();
        let filters = $(this).serialize();
        loadTopSellingChart(filters);
    });
</script>

