@extends('layouts.user')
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
                              <h4>Manage Agrovet Sales</h4>
                              {{-- <div class="card-header-action">
                                  <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-plus"></i></a>
                              </div> --}}
                              <div class="card-header-action">
                                  <a href="{{url('sales/create')}}" class="btn btn-primary"><i class="fas fa-plus"></i></a>
                              </div>
                          </div>
                        </div>
                        <div class="card-body">
                          <div class="table-responsive">
                            <table class="table table-stripe" id="table-1">
                              <thead>
                                <tr>
                                  <th class="text-center">
                                    #
                                  </th>
                                   <th>Product</th>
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
                                                {{-- <td>{{ $item->product->category->category ?? 'N/A' }}</td> --}}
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
                      <!-- Modal with form -->
                <div class="modal fade" id="exampleModal" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="formModal"
                  aria-hidden="true">
                  <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="formModal">CREATE AGROVET SALES</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                          <div class="modal-body">
                            <form class="" action="#" method="post">
                              <div class="row">
                                @csrf
                                <div class="col-lg-6">
                                  <div class="form-group">
                                    <label>Product Category</label>
                                    <select name="category_id" id="category_id" class="form-control" required>
                                        <option value="">-- Select Category --</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->category }}</option>
                                        @endforeach
                                    </select>
                                  </div>
                                  <div class="form-group">
                                    <label>Product Price</label>
                                    <div class="input-group">
                                      <input type="number" min="1" class="form-control" placeholder="prodct price" name="price" id="price">
                                    </div>
                                  </div>
                                   <div class="form-group">
                                    <label>Product Brand</label>
                                    <div class="input-group">
                                      <input type="text"  class="form-control" placeholder="product brand" name="brand" id="brand">
                                    </div>
                                  </div>
                                </div>
                                <div class="col-lg-6">
                                  <div class="form-group">
                                    <input type="hidden" class="form-control" placeholder="name" name="category_id" id="category_id">
                                    <label>Product Name</label>
                                    <div class="input-group">
                                      <input type="text"  class="form-control" placeholder="product name" name="product" id="product">
                                    </div>
                                  </div>
                                   <div class="form-group">
                                    <label>Stock Quantity</label>
                                    <div class="input-group">
                                      <input type="number" class="form-control" placeholder="product quantity" name="quantity" id="quantity">
                                    </div>
                                  </div>
                                  <div class="form-group">
                                    <label>Expiry Date</label>
                                    <div class="input-group">
                                      <input type="date" class="form-control" placeholder="Expiry Date" name="expiry_date" id="expiry_date">
                                    </div>
                                  </div>
                                </div>
                                </div>
                              <button type="button" class="btn btn-primary m-t-15 create-sale">CREATE</button>
                            </form>
                          </div>
                    </div>
                  </div>
                </div>

                            <!-- Modal with form -->
                <div class="modal fade" id="editProductModal" tabindex="-1" role="dialog" aria-labelledby="formModal"
                  aria-hidden="true">
                  <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="formModal">CREATE AGROVET PRODUCT</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                          <div class="modal-body">
                            <form class="" action="#" method="post">
                              <div class="row">
                                @csrf
                                <div class="col-lg-6">
                                  <div class="form-group">
                                    <input type="hidden" id="product_id">
                                    <label>Product Category</label>
                                    <select name="_category_id" id="_category_id" class="form-control" required>
                                        <option value="">-- Select Category --</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->category }}</option>
                                        @endforeach
                                    </select>
                                  </div>
                                  <div class="form-group">
                                    <label>Product Price</label>
                                    <div class="input-group">
                                      <input type="number" min="1" class="form-control" placeholder="prodct price" name="_price" id="_price">
                                    </div>
                                  </div>
                                   <div class="form-group">
                                    <label>Product Brand</label>
                                    <div class="input-group">
                                      <input type="text"  class="form-control" placeholder="product brand" name="_brand" id="_brand">
                                    </div>
                                  </div>
                                </div>
                                <div class="col-lg-6">
                                  <div class="form-group">
                                    <label>Product Name</label>
                                    <div class="input-group">
                                      <input type="text"  class="form-control" placeholder="product name" name="_product" id="_product">
                                    </div>
                                  </div>
                                   <div class="form-group">
                                    <label>Product Quantity</label>
                                    <div class="input-group">
                                      <input type="number" class="form-control" placeholder="product quantity" name="_quantity" id="_quantity">
                                    </div>
                                  </div>
                                  <div class="form-group">
                                    <label>Expiry Date</label>
                                    <div class="input-group">
                                      <input type="date" class="form-control" placeholder="Expiry Date" name="_expiry_date" id="_expiry_date">
                                    </div>
                                  </div>
                                </div>
                                <div class="col-lg-12">
                                  <div class="form-group">
                                        <label>Description</label>
                                        <textarea class="form-control" placeholder="description" name="_description" id="_description" cols="30" rows="10"></textarea>
                                          @error('description')
                                          <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                      </div>
                                  </div>
                                </div>
                              <button type="button" class="btn btn-primary m-t-15 update-product">UPDATE</button>
                            </form>
                          </div>
                    </div>
                  </div>
                </div>
              @include('partials.settingSidebar')
          </div> 
@endsection
