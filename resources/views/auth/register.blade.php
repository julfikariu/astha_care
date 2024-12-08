@extends('frontend.layouts.master')

@section('styles')
    <style>
        .or-container {
            align-items: center;
            color: #ccc;
            display: flex;
            margin: 25px 0;
        }
        .line-separator {
            background-color: #ccc;
            flex-grow: 5;
            height: 1px;
        }
        .or-label {
            flex-grow: 1;
            margin: 0 15px;
            text-align: center;
        }

        .btn-google{
            background-color: rgb(221, 75, 57);
        }
        .btn-google:active, .btn-google:hover{
            background: rgb(142, 50, 36);
            color: #fff;
        }

        .btn-linkedin {
            background: #0E76A8;
            border-radius: 5px;
            color: #fff;
            border-width: 1px;
            border-style: solid;
            border-color: #084461;
        }
        .btn-facebook {
            background: #2374f2;
            border-radius: 5px;
            color: #fff;
            border-width: 1px;
            border-style: solid;
            border-color: #1e65ca;
        }
        .btn-linkedin:link,.btn-facebook, .btn-linkedin:visited {
            color: #fff;
        }
        .btn-linkedin:active, .btn-linkedin:hover {
            background: #084461;
            color: #fff;
        }
        .btn-facebook:active, .btn-facebook:hover {
            background: #144692;
            color: #fff;
        }
    </style>
@endsection

@section('content')
    <div  style="background: #daddfd">
        <div class="container">
            <div class="row">
                <div class="col-sm-10 col-md-8 col-lg-6 mx-auto">
                    <div class="card border-0 shadow rounded-3 my-5">
                        <div class="card-body p-4 p-sm-5">
                            <h4 class="card-title text-center mb-5 fw-light fs-5">Welcome to One Zero BD</h4>

                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="floatingInputName" name="name" placeholder="Full name" >
                                    <label for="floatingInputName">Full Name</label>
                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="floatingInput" name="email" placeholder="name@example.com">
                                    <label for="floatingInput">Email address</label>
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control  @error('password') is-invalid @enderror" id="floatingPassword" name="password" required autocomplete="current-password"
                                           placeholder="Password">
                                    <label for="floatingPassword">Password</label>
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control  @error('password_confirmation') is-invalid @enderror" id="floatingPasswordConfirm" name="password_confirmation" required
                                           placeholder="Confirm Password">
                                    <label for="floatingPasswordConfirm">Confirm Password</label>
                                    @error('password_confirmation')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>


                                <div class="d-grid">
                                    <button class="btn btn-primary btn-login text-uppercase fw-bold py-3" type="submit">Sign
                                        Up Now</button>
                                </div>
                                <p class="mt-3">Already sign up <a class="white" href="{{ route('login') }}">Sign In Now</a></p>

                                <div class="or-container">
                                    <div class="line-separator"></div>
                                    <div class="or-label">or sign up with </div>
                                    <div class="line-separator"></div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <a href="{{ url('auth/facebook') }}" title="LinkedIn" class="btn btn-facebook btn-lg w-100 "><i class="fab fa-facebook-f fa-fw"></i> Sign up with Facebook</a>
                                        <a href="{{ url('auth/google') }}" class="btn btn-lg btn-block btn-primary w-100 btn-google mt-2" ><i class="fab fa-google me-2"></i> Sign up with google</a>
                                        {{--<a class="btn btn-lg btn-google btn-block text-uppercase btn-outline-danger" href="#"><img src="https://img.icons8.com/color/16/000000/google-logo.png"> Signup Using Google</a>--}}

                                        <a href="{{ url('auth/linkedin') }}" title="LinkedIn" class="btn btn-linkedin btn-lg w-100 mt-2"><i class="fab fa-linkedin-in fa-fw"></i> Sign up with linkedIn</a>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
