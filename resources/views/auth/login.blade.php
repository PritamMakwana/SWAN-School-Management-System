@extends('admin.layouts.app') @section('title', getConfig('config_app_name') ??
'') @section('auth')
<section class="vh-100">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col col-xl-10">
                <div class="card br-1">
                    <div class="row g-0">
                        <div class="col-md-6 col-lg-5 d-none d-md-block">

                            <img src="{!! !empty(getConfig('config_login_image')) ? getConfig('config_login_image') : url('images/login/login.jpg') !!}"
                                alt="login form" class="img-fluid br-all" />

                        </div>
                        <div class="col-md-6 col-lg-7 d-flex align-items-center">
                            <div class="card-body p-4 p-lg-5 text-black">
                                <div class="d-flex align-items-center mb-3 pb-1">
                                    <i class="fas fa-cubes fa-2x me-3 cube-color"></i>

                                    <span class="h1 fw-bold mb-0">Swan Admin</span>

                                </div>
                                <h5 class="fw-normal mb-3 pb-3 ls-1">
                                    Sign into your account
                                </h5>
                                 <form action="{{route('login')}}" method="post">
                                    @csrf

                                    <div class="form-outline mb-4">
                                        <label class="form-label" for="form2Example17">Email Address</label>
                                        <input type="email" placeholder="Enter Email Address" id="email"
                                            class="form-control form-control-lg emailBox" name="email" required
                                            autocomplete="email" autofocus />
                                          
                                        @error('errorMessage')
                                        <span class="invalid-feedback-login" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="form-outline mb-4">
                                        <label class="form-label" for="form2Example17">Password</label>
                                        <input type="password" placeholder="Enter Password" id="password" 
                                            class="form-control form-control-lg" name="password" required
                                             />
                                          
                                    </div>
                                    <div class="pt-1 mb-4">
    
                                        <button  class="btn btn-primary btn-lg btn-block send-otp" type="submit">
                                          Login
                                        </button>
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
@endsection 
@push('scripts')
@endpush
