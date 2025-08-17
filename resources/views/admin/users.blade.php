@extends('layouts.app') 

@section('title', 'Users Page')
@section('content')
          <div class="main-content">
              <section class="section">
                <div class="section-body">
                  <div class="row">
                    <div class="col-12">
                      <div class="card">
                        <div class="card-header">
                          <div class="card-header">
                              <h4>Manage System Users</h4>
                              <div class="card-header-action">
                                  <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-user-plus"></i></a>
                              </div>
                          </div>
                        </div>
                        <div class="card-body">
                          <div class="table-responsive">
                            <table class="table table-striped" id="table-1">
                              <thead>
                                <tr>
                                  <th class="text-center">
                                    #
                                  </th>
                                  <th>Name</th>
                                  <th>Email</th>
                                  <th>Phone</th>
                                  <th>Role</th>
                                  <th>Status</th>
                                  <th>Date Created</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                @foreach ($users as $user)
                                  <tr>
                                      <td>{{ $loop->iteration }}</td>
                                      <td>{{ $user->name }}</td>
                                      <td>{{ $user->email }}</td>
                                      <td>{{ $user->phone }}</td>
                                      <td>{{ $user->role }}</td>
                                       <td>
                                        @if ($user->status === 'active')
                                          <div class="badge badge-success badge-shadow">Active</div>
                                        @elseif ($user->status === 'inactive')
                                          <div class="badge badge-danger badge-shadow">Inactive</div>
                                        @else
                                          <div class="badge badge-secondary badge-shadow">{{ ucfirst($user->status) }}</div>
                                        @endif
                                      </td>

                                      <td>{{ $user->created_at }}</td>
                                      <td>
                                          <a class="ms-2 text-dark edit-user"  href="#" data-id="{{ $user->id }}">
                                              <i class="fas fa-user-edit"></i>
                                          </a>
                                          <a class="ms-2 text-danger delete-user"  href="#" data-id="{{ $user->id }}">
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
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="formModal">CREATE SYSTEM USER</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <form class="" action="#" method="post">
                          @csrf
                          <div class="form-group">
                            <label>Name</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <i class="fas fa-user"></i>
                                </div>
                              </div>
                              <input type="text" class="form-control" placeholder="name" name="name" id="name">
                            </div>
                          </div>
                          <div class="form-group">
                            <label>Email</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <i class="fas fa-envelope"></i>
                                </div>
                              </div>
                              <input type="email" class="form-control" placeholder="Email" name="email" id="email">
                            </div>
                          </div>
                          <div class="form-group">
                            <label>Phone</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <i class="fas fa-phone"></i>
                                </div>
                              </div>
                              <input type="number" class="form-control" placeholder="phone" name="phone" id="phone">
                            </div>
                          </div>
                           <div class="form-group">
                            <label>Role</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <i class="fas fa-user-tag"></i>
                                </div>
                              </div>
                              <select class="form-control" name="role" id="role">
                                <option value="">Select Role</option>
                                {{-- <option value="admin">Admin</option> --}}
                                <option value="agronomist">agronomist</option>
                                <option value="user">User</option>
                              </select>
                            </div>
                          </div>
                          <div class="form-group">
                            <label>Password</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <i class="fas fa-lock"></i>
                                </div>
                              </div>
                              <input type="password" class="form-control" placeholder="Password" name="password" id="password">
                            </div>
                          </div>
                          <button type="button" class="btn btn-primary m-t-15 create-user">CREATE</button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>

                    <!-- Modal with form -->
                <div class="modal fade" id="editUsereModal" tabindex="-1" role="dialog" aria-labelledby="formModal"
                  aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="formModal">EDIT SYSTEM USER DETAILS</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <form class="" action="#" method="post">
                          @csrf
                          <div class="form-group">
                            <input type="hidden" id="user_id">
                            <label>Name</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <i class="fas fa-user"></i>
                                </div>
                              </div>
                              <input type="text" class="form-control" placeholder="name" name="_name" id="_name">
                            </div>
                          </div>
                          <div class="form-group">
                            <label>Email</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <i class="fas fa-envelope"></i>
                                </div>
                              </div>
                              <input type="email" class="form-control" placeholder="Email" name="_email" id="_email">
                            </div>
                          </div>
                          <div class="form-group">
                            <label>Phone</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <i class="fas fa-phone"></i>
                                </div>
                              </div>
                              <input type="number" class="form-control" placeholder="phone" name="_phone" id="_phone">
                            </div>
                          </div>
                          <div class="form-group">
                            <label>Role</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <i class="fas fa-user-tag"></i>
                                </div>
                              </div>
                              <select class="form-control" name="_role" id="_role">
                                <option value="">Select Role</option>
                                <option value="admin">Admin</option>
                                <option value="agronomist">agronomist</option>
                                <option value="user">User</option>
                              </select>
                            </div>
                          </div>
                          <div class="form-group">
                            <label>Status</label>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <i class="fas fa-toggle-on"></i>
                                </div>
                              </div>
                              <select class="form-control" name="_status" id="_status">
                                <option value="">Select Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                              </select>
                            </div>
                          </div>


                          <button type="button" class="btn btn-primary m-t-15 update-user">UPDATE</button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>




              @include('partials.settingSidebar')
          </div>   
@endsection