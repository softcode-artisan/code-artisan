@extends('layouts.main')
@section('title', 'categories Page')

@section('content')
      <!-- Main Content -->
       <div class="main-content">
              <section class="section">
                <div class="section-body">
                  <div class="row">
                    <div class="col-7">
                      <div class="card">
                        <div class="card-header">
                          <div class="card-header">
                              <h4>Manage Agrovet Categories</h4>
                              {{-- <div class="card-header-action">
                                  <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-user-plus"></i></a>
                              </div> --}}
                          </div>
                        </div>
                        <div class="card-body">
                          <div class="table-responsive">
                            <table class="table table-striped datatable" id="_table-1">
                              <thead>
                                <tr>
                                  <th class="text-center">
                                    #
                                  </th>
                                  <th>Category</th>
                                  <th>Description</th>
                                  <th>Date Created</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                @foreach ($categories as $category)
                                  <tr>
                                      <td>{{ $loop->iteration }}</td>
                                      <td>{{ $category->category }}</td>
                                      <td>{{ $category->description }}</td>
                                      <td>{{ $category->created_at }}</td>
                                      <td>
                                          <a class="ms-2 text-dark edit-category"  href="#" data-id="{{ $category->id }}">
                                              <i class="fas fa-edit"></i>
                                          </a>
                                          <a class="ms-2 text-danger delete-category"  href="#" data-id="{{ $category->id }}">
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

                    <div class="col-5">
                      <div class="card">
                           @include('partials.message')
                        <div class="card-header">
                          <div class="card-header">
                              <h4>Create Agrovet Category</h4>
                              {{-- <div class="card-header-action">
                                  <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-user-plus"></i></a>
                              </div> --}}
                          </div>
                        </div>
                        <div class="card-body">
                            <form class="" action="{{route('category.create')}}" method="post">
                                @csrf
                                <div class="form-group">
                                    <label>Category Name</label>
                                    <input type="text" class="form-control" placeholder="category" name="category" id="category">
                                    @error('category')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                </div>
                                <div class="form-group">
                                    <label>Description</label>
                                     <textarea class="form-control" placeholder="description" name="description" id="description" cols="30" rows="10"></textarea>
                                        @error('description')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                </div>
                                <button type="submit" class="btn btn-primary m-t-15">CREATE</button>
                            </form>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </section>
                      <!-- Modal with form -->
                <div class="modal fade" id="editCategoryModal" tabindex="-1" role="dialog" aria-labelledby="formModal"
                  aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="formModal">EDIT AGROVET CATEGORY</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <form class="" action="#" method="post">
                          @csrf
                          <div class="form-group">
                              <input type="hidden" class="form-control" placeholder="name" name="category_id" id="category_id">
                            <label>Category Name</label>
                            <div class="input-group">
                              <input type="text" class="form-control" placeholder="name" name="_category" id="_category">
                            </div>
                          </div>
                           <div class="form-group">
                                <label>Description</label>
                                 <textarea class="form-control" placeholder="description" name="_description" id="_description" cols="30" rows="10"></textarea>
                                    @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                            </div>
                          <button type="button" class="btn btn-primary m-t-15 update-category">UPDATE</button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              @include('partials.settingSidebar')
          </div> 
@endsection

