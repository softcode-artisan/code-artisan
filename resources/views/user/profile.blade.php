@extends('layouts.user')
@section('title', 'User Profile Page')

@section('content')
           <!-- Main Content -->
        <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row mt-sm-4">
              <div class="col-12 col-md-12 col-lg-4">
                <div class="card author-box">
                  <div class="card-body">
                    <div class="author-box-center">
                      <img alt="image" src="{{asset('static/assets/img/admin.png')}}" class="rounded-circle author-box-picture">
                      <div class="clearfix"></div>
                      <div class="author-box-name text-uppercase">
                        <a href="#">{{Auth::user()->name}}</a>
                      </div>
                      <div class="author-box-job text-uppercase">{{Auth::user()->role}}</div>
                    </div>
                    {{-- <div class="text-center">
                      <div class="author-box-description">
                        <p>
                          Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur voluptatum alias molestias
                          minus quod dignissimos.
                        </p>
                      </div>
                      <div class="mb-2 mt-3">
                        <div class="text-small font-weight-bold">Follow Hasan On</div>
                      </div>
                      <a href="#" class="btn btn-social-icon mr-1 btn-facebook">
                        <i class="fab fa-facebook-f"></i>
                      </a>
                      <a href="#" class="btn btn-social-icon mr-1 btn-twitter">
                        <i class="fab fa-twitter"></i>
                      </a>
                      <a href="#" class="btn btn-social-icon mr-1 btn-github">
                        <i class="fab fa-github"></i>
                      </a>
                      <a href="#" class="btn btn-social-icon mr-1 btn-instagram">
                        <i class="fab fa-instagram"></i>
                      </a>
                      <div class="w-100 d-sm-none"></div>
                    </div> --}}
                  </div>
                </div>
                <div class="card">
                  <div class="card-header">
                    <h4>Personal Details</h4>
                  </div>
                  <div class="card-body">
                    <div class="py-4">
                      <p class="clearfix">
                        <span class="float-left">
                          Name
                        </span>
                        <span class="float-right text-muted text-uppercase">
                          {{Auth::user()->name}}
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Phone
                        </span>
                        <span class="float-right text-muted">
                          {{Auth::user()->phone}}
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          EMail
                        </span>
                        <span class="float-right text-muted">
                          {{Auth::user()->email}}
                        </span>
                      </p>
                       <p class="clearfix">
                        <span class="float-left">
                          Status
                        </span>
                        <span class="float-right text-muted">
                             {{-- {{}} --}}
                              @if (Auth::user()->status === 'active')
                               <span class="badge badge-success badge-shadow">Active</span>
                              @elseif (Auth::user()->status === 'inactive')
                                <span class="badge badge-danger badge-shadow">Inactive</span>
                              @else
                                <span class="badge badge-secondary badge-shadow">{{ ucfirst($user->status) }}</span>
                              @endif                  
                        </span>
                      </p>
                     {{-- <p class="clearfix">
                        <span class="float-left">
                          Twitter
                        </span>
                        <span class="float-right text-muted">
                          <a href="#">@johndeo</a>
                        </span>
                      </p> --}}
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-12 col-lg-8">
                <div class="card">
                  <div class="padding-20">
                    <ul class="nav nav-tabs" id="myTab2" role="tablist">
                      <li class="nav-item">
                        <a class="nav-link active" id="home-tab2" data-toggle="tab" href="#about" role="tab"
                          aria-selected="true">Personal Details</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" id="profile-tab2" data-toggle="tab" href="#settings" role="tab"
                          aria-selected="false">Setting</a>
                      </li>
                    </ul>
                    <div class="tab-content tab-bordered" id="myTab3Content">
                      <div class="tab-pane fade show active" id="about" role="tabpanel" aria-labelledby="home-tab2">
                        <form acvtion="#" method="post" class="needs-validation">
                          @csrf
                          <div class="card-header">
                            <h4>Edit Profile</h4>
                          </div>
                          <div class="card-body">
                            <div class="row">
                              <div class="form-group col-md-6 col-12">
                                <input type="hidden" value="{{Auth::user()->id}}" id="user_id">
                                <label>Name</label>
                                <input type="text" class="form-control" id="name" value="{{Auth::user()->name}}" required>
                                <div class="invalid-feedback">
                                  Please fill in the first name
                                </div>
                              </div>
                              <div class="form-group col-md-6 col-12">
                                <label>Role</label>
                                <input type="text" class="form-control"  value="{{Auth::user()->role}}" readonly>
                              </div>
                            </div>
                            <div class="row">
                              <div class="form-group col-md-7 col-12">
                                <label>Email</label>
                                <input type="email" class="form-control" id="email" value="{{Auth::user()->email}}" required>
                                <div class="invalid-feedback">
                                  Please fill in the email
                                </div>
                              </div>
                              <div class="form-group col-md-5 col-12">
                                <label>Phone</label>
                                <input type="tel" class="form-control" id="phone" value="0{{Auth::user()->phone}}">
                              </div>
                            </div>
                          </div>
                          <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary updateProfile" data-toggle="tooltip" title="Save, Change!">Save Changes</button>
                          </div>
                        </form>                   
                      </div>
                      <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="profile-tab2">
                          <form action-="#" method="post" class="needs-validation" id="changePasswordForm">
                            <div class="card-header">
                              <h4>Change Password</h4>
                            </div>
                            <div class="card-body">
                              <div class="row">
                                <div class="form-group col-md-12">
                                  <label>Current Password</label>
                                  <input type="test" class="form-control" required id="currentPassword">
                                  <div class="invalid-feedback">
                                    Please fill in the current password
                                  </div>
                                </div>
                                {{-- <div class="form-group col-md-6 col-12">
                                  <label>Last Name</label>
                                  <input type="text" class="form-control" value="Deo">
                                  <div class="invalid-feedback">
                                    Please fill in the last name
                                  </div>
                                </div> --}}
                              </div>
                              <div class="row">
                                <div class="form-group col-md-6 col-12">
                                  <label>New Password</label>
                                  <input type="password" class="form-control" id="password" required>
                                  <div class="invalid-feedback">
                                    Please fill in the password
                                  </div>
                                </div>
                                <div class="form-group col-md-6 col-12">
                                  <label>Retype New Password</label>
                                  <input type="password" class="form-control" id="password1" required>
                                </div>
                              </div>
                            </div>
                            <div class="card-footer text-right">
                              <button type="submit" class="btn btn-primary changePassword">Save Changes</button>
                            </div>
                          </form>
                      </div>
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
