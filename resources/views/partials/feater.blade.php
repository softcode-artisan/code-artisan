  <!-- General JS Scripts -->
  <script src="{{ asset('static/assets/js/app.min.js') }}"></script>

  <script src="{{ asset('static/assets/bundles/datatables/datatables.min.js') }}"></script>
  <script src="{{ asset('static/assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
  <script src="{{asset('static/plugins/simple-datatables/simple-datatables.js')}}"></script>
  <script src="{{ asset('static/assets/bundles/jquery-ui/jquery-ui.min.js') }}"></script>
  <!-- Page Specific JS File -->
  <script src="{{ asset('static/assets/js/page/datatables.js') }}"></script>
  <!-- JS Libraies -->
  <script src="{{ asset('static/assets/bundles/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{asset('static/assets/bundles/chartjs/chart.min.js')}}"></script>

  <!-- Page Specific JS File -->
  {{-- <script src="{{ asset('static/assets/js/page/index.js') }}"></script> --}}
  <!-- Template JS File -->
  <script src="{{ asset('static/assets/js/scripts.js') }}"></script>
  <!-- Custom JS File -->
  <script src="{{ asset('static/assets/js/custom.js') }}"></script>

  <script src="{{ asset('static/plugins/toastr.min.js') }}"></script>
  <script src="{{ asset('static/plugins/sweetalert2@11.js') }}"></script>
  @stack('scripts')
</body>
<!-- index.html  21 Nov 2019 03:47:04 GMT -->
</html>

