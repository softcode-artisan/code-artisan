@include('partials.header')
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
       @include('partials.navbar')
        @include('agronomist.include.sidebar')

        <!-- Main Content -->
        @yield('content')

        @include('partials.footer')
    </div>
  </div>

@include('partials.feater')

