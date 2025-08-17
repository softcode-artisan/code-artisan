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
          <div class="section-body">
            <div class="row clearfix">
              <div class="col-lg-12 col-md-6 col-sm-12 col-xs-12 col-6">
                <div class="card">
                  <div class="card-header">
                    <h4>Bar CHart</h4>
                    <form id="filterForm">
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
                </form>
                  </div>
                  <div class="card-body">
                    <div class="recent-report__chart">
                      {{-- <div id="chart1"></div> --}}
                      <canvas id="topSellingChart" height="100"></canvas>
                    </div>
                  </div>
                </div>
              </div>
              {{-- <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 col-6">
                <div class="card">
                  <div class="card-header">
                    <h4>Bar Chart</h4>
                  </div>
                  <div class="card-body">
                    <div class="recent-report__chart">
                      <div id="chart2"></div>
                    </div>
                  </div>
                </div>
              </div> --}}
            </div>
          </div>
        </section>
        @include('partials.settingSidebar')
    </div>
  </div>

@include('partials.feater')

    