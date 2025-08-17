@extends('layouts.user')
@section('title', 'Create Sales')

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
                              <h4>Create Agrovet Sales</h4>
                              {{-- <div class="card-header-action">
                                  <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-plus"></i></a>
                              </div> --}}
                              <div class="card-header-action">
                                  <a href="{{url('sales')}}" class="btn btn-danger"><i class="fas fa-arrow-alt-circle-left"></i></a>
                              </div>
                          </div>
                        </div>
                        <div class="card-body">
                            <form action="#" method="POST" id="salesForm">
                                @csrf
                                <div class="sales-items">
                                    <div class="sales-item row mb-2">
                                        <!-- Category -->
                                        <div class="col-md-2">
                                            <select name="items[0][category_id]" class="form-control category-select">
                                                <option value="">Select Category</option>
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}">{{ $cat->category }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Product -->
                                        <div class="col-md-2">
                                            <select name="items[0][product_id]" class="form-control product-select" disabled>
                                                <option value="">Select Product</option>
                                            </select>
                                        </div>
                                            <!-- Availlable Quantity -->
                                        <div class="col-md-2">
                                            <input type="number" name="available_quantity" class="form-control available_quantity" min="1" readonly placeholder="Qty">
                                        </div>

                                        <!-- Quantity -->
                                        <div class="col-md-1">
                                            <input type="number" name="items[0][quantity]" class="form-control quantity" min="1" placeholder="Qty">
                                        </div>

                                        <!-- Price -->
                                        <div class="col-md-2">
                                            <input type="text" class="form-control price" placeholder="Price" readonly>
                                        </div>

                                        <!-- Subtotal -->
                                        <div class="col-md-2">
                                            <input type="text" class="form-control subtotal" placeholder="Subtotal" readonly>
                                        </div>

                                        <!-- Remove row -->
                                        <div class="col-md-1 mt-1">
                                            <button type="button" class="btn btn-danger btn-sm remove-row">&times;</button>
                                        </div>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-sm btn-primary" id="add-more">Add More</button>

                                <div class="form-group mt-3">
                                    <label>Total:</label>
                                    <input type="text" name="total" id="total" class="form-control" readonly>
                                </div>

                                <button type="submit" class="btn btn-success submit-sale">Submit Sale</button>
                            </form>


                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </section>
              @include('partials.settingSidebar')
          </div> 
@endsection
