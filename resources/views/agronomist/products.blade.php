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
                              <h4>Manage Agrovet Product</h4>
                              <div class="card-header-action">
                                  <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-plus"></i></a>
                              </div>
                          </div>
                        </div>
                        <div class="card-body">
                          <div class="table-responsive">
                            <table class="table table-striped datatable" id="_products-table">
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
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                @foreach ($products as $product)
                                  <tr>
                                      <td>{{ $loop->iteration }}</td>
                                      <td>{{ $product->product }}</td>
                                      <td>{{ $product->price }}</td>
                                      <td>
                                        @if ($product->quantity  >= 50)
                                          <div class="badge badge-success badge-shadow">{{ $product->quantity  }}</div>
                                        @elseif ($product->quantity  >= 25 && $product->quantity < 50)
                                          <div class="badge badge-info badge-shadow">{{ $product->quantity  }}</div>
                                        @elseif ($product->quantity  >= 5 && $product->quantity < 25 )
                                          <div class="badge badge-warning badge-shadow">{{ $product->quantity  }}</div>
                                        @else
                                          <div class="badge badge-danger badge-shadow">{{ ucfirst($product->quantity) }}</div>
                                        @endif
                                      </td>
                                      </td>
                                      <td>{{ $product->brand }}</td>
                                      <td>{{ $product->expiry_date }}</td>
                                      <td>{{ $product->created_at }}</td>
                                      <td>
                                          <a class="ms-2 text-dark edit-product"  href="#" data-id="{{ $product->id }}">
                                              <i class="fas fa-edit"></i>
                                          </a>
                                          <a class="ms-2 text-danger delete-product"  href="#" data-id="{{ $product->id }}">
                                              <i class="fas fa-trash"></i>
                                          </a>
                                      </td> 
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
                      <!-- Modal with form -->
                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="formModal"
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
                                    <label>Product Quantity</label>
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
                                <div class="col-lg-12">
                                  <div class="form-group">
                                        <label>Description</label>
                                        <textarea class="form-control" placeholder="description" name="description" id="description" cols="30" rows="10"></textarea>
                                          @error('description')
                                          <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                      </div>
                                  </div>
                                </div>
                              <button type="button" class="btn btn-primary m-t-15 create-product">CREATE</button>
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
@push('scripts')
  <script>
    $(document).ready(function () {
        @if(isset($outOfStockProducts) && count($outOfStockProducts))
            @foreach($outOfStockProducts as $product)
                toastr.error("Product '{{ $product }}' is out of stock!", "Stock Alert", {
                    timeOut: 6000,
                    progressBar: true,
                    closeButton: true,
                });
            @endforeach
        @endif
    });
</script> 
@endpush

