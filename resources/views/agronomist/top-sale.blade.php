@extends('layouts.main')
@section('title', 'products Page')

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
                              <h4>Top Selling Products by Revenue</h4>
                              {{-- <div class="card-header-action">
                                  <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-plus"></i></a>
                              </div> --}}
                          </div>
                        </div>
                        <div class="card-body">
                          <div class="table-responsive">
                            <table class="table table-striped" id="tableExport">
                              <thead>
                                <tr>
                                  <th class="text-center">
                                    #
                                  </th>
                                  <th>Product</th>
                                  <th>Total Quantity</th>
                                {{--   <th>Price</th> --}}
                                  <th>Total Revenue</th>
                                  {{-- <th>Created date</th> --}}
                                </tr>
                              </thead>
                              <tbody>
                                @foreach ($topSelling as $item)
                                  <tr>
                                      <td>{{ $loop->iteration }}</td>
                                      <td>{{ $item->product->product }}</td>
                                       <td>{{ $item->quantity }}</td>
                                     {{-- <td>{{number_format($item->price, 2)  }}</td> --}}
                                      <td>{{ number_format($item->total_revenue, 2) }}</td>

                                      {{-- <td>{{ $item->created_at }}</td> --}}
                                  </tr>
                                @endforeach
                              </tbody>
                            </table>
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