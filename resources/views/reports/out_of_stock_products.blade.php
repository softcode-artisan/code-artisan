@extends('layouts.main')
@section('title', 'Out Of Stock Product')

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
                              <h4>OUT OF STOCK PRODUCT</h4>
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
                                  <th>price</th>
                                  <th>Quantity</th>
                                  <th>Brand</th>
                                  <th>EXP date</th>
                                  <th>Created date</th>
                                </tr>
                              </thead>
                              <tbody>
                                @foreach ($products as $product)
                                  <tr>
                                      <td>{{ $loop->iteration }}</td>
                                      <td>{{ $product->product }}</td>
                                      <td>{{ $product->price }}</td>
                                      <td>{{ $product->quantity }}</td>
                                      <td>{{ $product->brand }}</td>
                                      <td>{{ $product->expiry_date }}</td>
                                      <td>{{ $product->created_at }}</td>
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

