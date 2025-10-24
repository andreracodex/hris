@extends('layouts.backend.base')

@push('script')
    <script src="{{ asset('/assets/js/form-validation-custom.js') }}"></script>
@endpush


@section('content')
<!-- page-wrapper Start-->
<div class="row">
    <div class="col-xl-7"><img class="bg-img-cover bg-center" src="{{ asset('/assets/images/login/2.jpg') }}"
            alt="looginpage"></div>
    <div class="col-xl-5 p-0">
        <div class="login-card">
            <form class="theme-form login-form needs-validation" novalidate="" method="POST" action="{{ route('login') }}">
            @csrf
                <h4>Login</h4>
                <h6>Welcome back! Log in to your account.</h6>
                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-group"><span class="input-group-text"><i class="icon-email"></i></span>
                        <input id="email" class="form-control" type="email" name="email" :value="old('email')" required autofocus placeholder="Email">
                        <div class="invalid-tooltip">Please enter email address</div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-group"><span class="input-group-text"><i class="icon-lock"></i></span>
                        <input class="form-control" type="password" name="password" required
                            placeholder="Password">
                        <div class="show-hide"><span class="show"></span></div>
                        <div class="invalid-tooltip">Please enter proper password</div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="checkbox">
                        <input id="checkbox1" type="checkbox">
                        <label class="text-muted" for="checkbox1">Remember password</label>
                    </div><a class="link" href="{{ route('password.request') }}">Forgot password?</a>
                </div>
                <div class="form-group">
                    <button class="btn btn-primary btn-sm" type="submit">Sign In</button>
                </div>
                {{-- <div class="login-social-title">
                    <h5>Sign in with</h5>
                </div>
                <div class="form-group">
                    <ul class="login-social">
                        <li><a href="{{ url('auth/google') }}"><i class="fa fa-google"></i></a>
                        </li>
                        <li><a href="{{ url('auth/google') }}"><i data-feather="twitter"></i></a>
                        </li>
                    </ul>
                </div>
                <p>Don't have account?<a class="ms-2" href="{{ route('register') }}">Create Account</a></p> --}}
            </form>
        </div>
    </div>
</div>
@endsection
