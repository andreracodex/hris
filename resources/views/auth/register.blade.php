@extends('layouts.backend.base')

@push('script')
    <script src="{{ asset('/assets/js/login.js') }}"></script>
@endpush


@section('content')
<div class="row m-0">
    <div class="col-xl-5"><img class="bg-img-cover bg-center" src="{{ asset('/assets/images/login/3.jpg') }}"
            alt="looginpage"></div>
    <div class="col-xl-7 p-0">
        <div class="login-card flex">
            <form class="theme-form login-form needs-validation" novalidate="" onSubmit="return checkPassword(this)"
                method="POST" action="{{ route('register') }}">
                @csrf
                <h4>Create your account</h4>
                <h6>Enter your personal details to create account</h6>
                <div class="form-group">
                    <label>Your Name</label>
                    <div class="small-group">
                        <div class="input-group"><span class="input-group-text"><i class="icon-user"></i></span>
                            <input class="form-control" name="name" :value="old('name')" required autofocus type="text"
                                placeholder="First Name">
                            <div class="invalid-tooltip">Please enter proper name</div>
                        </div>
                        <div class="input-group"><span class="input-group-text"><i class="icon-user"></i></span>
                            <input class="form-control" name="last_name" :value="old('last_name')" required autofocus
                                type="text" placeholder="Last Name">
                            <div class="invalid-tooltip">Please enter proper lastname.</div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-group"><span class="input-group-text"><i class="icon-email"></i></span>
                        <input class="form-control" name="email" type="email" :value="old('email')" required
                            placeholder="test@example.com">
                        <div class="invalid-tooltip">Please enter proper email.</div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-group"><span class="input-group-text"><i class="icon-lock"></i></span>
                        <input class="form-control" type="password" name="password" required placeholder="*********"
                            autocomplete="new-password">
                        <div class="invalid-tooltip">Please enter proper password.</div>
                        <div class="show-hide"><span class="show"> </span></div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <div class="input-group"><span class="input-group-text"><i class="icon-lock"></i></span>
                        <input class="form-control" type="password" name="password_confirmation" required
                            placeholder="*********">
                        <div class="invalid-tooltip">Please enter match confirm password.</div>
                        <div class="show-hide"><span class="show"> </span></div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="checkbox">
                        <input id="checkbox1" type="checkbox" required>
                        <label class="text-muted" for="checkbox1">Agree with <span>Privacy Policy </span></label>
                        <div class="invalid-tooltip">Please checklist Agreement.</div>
                    </div>
                </div>
                <div class="form-group">
                    <button class="btn btn-primary btn-block" type="submit">Create Account</button>
                </div>
                <div class="login-social-title">
                    <h5>Sign in with</h5>
                </div>
                <div class="form-group">
                    <ul class="login-social">
                        <li><a href="{{ url('auth/google') }}"><i class="fa fa-google"></i></a>
                        </li>
                    </ul>
                </div>
                <p>Already have an account?<a class="ms-2" href="{{ route('login') }}">Sign in</a></p>
            </form>
        </div>
    </div>
</div>
@endsection
