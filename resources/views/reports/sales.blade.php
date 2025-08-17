@extends('layouts.main')
@section('title', 'Sales Report Page')

@section('content')
      <!-- Main Content -->
       <div class="main-content">
              <section class="section">
                <div class="section-body">
                  <div class="row">
                    <div class="col-12">
                      <div class="card">
                        <div class="card-header">
                            <h4 class="">SALES REPORT</h4>
                            <div class="card-header-form col-10">
                                <form method="GET" action="{{ route('reports.sales') }}">
                                        @csrf
                                        <div class="form-row">
                                            <div class="col-4">
                                                <input type="date" name="start_date" class="form-control d-inline" value="{{ request('start_date') }}" required>
                                            </div>

                                            <div class="col-4">
                                                <input type="date" name="end_date" class="form-control d-inline" value="{{ request('end_date') }}" required>
                                            </div>

                                            <div class="col-2">
                                                <button type="submit" class="btn btn-primary">Generate</button>
                                            </div>
                                        </div>
                                    </form>
                            </div>
                        </div>
                        <div class="card-body">
                        @if(request()->filled(['start_date', 'end_date']))
                            <a href="{{ route('reports.sales.pdf', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}"
                            class="btn btn-icon icon-left btn-danger mb-2"><i class="fas fa-print"></i>
                                Download PDF
                            </a>
                        @endif
                        <div class="table-responsive">
                            <table class="table table-stripe" id="table-1">
                              <thead>
                                <tr>
                                  <th class="text-center">
                                    #
                                  </th>
                                   <th>Product</th>
                                   <th>Category</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Made By</th>
                                   <th>Created date</th>
                                </tr>
                              </thead>
                              <tbody>
                               @php $i = 1; @endphp

                                    @foreach ($sales as $sale)
                                        @foreach ($sale->items as $item)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $item->product->product ?? 'N/A' }}</td>
                                                <td>{{ $item->product->category->category ?? 'N/A' }}</td>
                                                <td>{{ number_format($item->price, 2) }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>{{ number_format($item->subtotal, 2) }}</td>
                                                <td>{{ $sale->user->name }}</td>
                                                 <td>{{ $item->created_at }}</td>
                                             </tr>
                                        @endforeach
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
