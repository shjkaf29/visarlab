@extends('frontend.layouts.master')

@section('main-content')

<section class="account">
    <div class="account__inner">
        <div class="account__left">
            <div class="account__thumb">
                <img src="{{ asset('assets/images/thumbs/account-thumb.png') }}" alt="">
            </div>
        </div>
        <div class="account__right">
            <div class="account__content login">
                <a class="navbar-brand logo" href="{{ route('frontend.pages.login')}}"><img src="{{ asset('assets/images/logo/logo.png')}}" alt=""></a>
                <form action="#" method="POST" class="account__form">
                    <h6 class="title">@lang('Login Account')</h6>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="name" class="form--label required">@lang('Username')</label>
                                <input type="text" class="form--control" id="name" placeholder="Write username">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="your-password" class="form--label required">@lang('Password')</label>
                                <div class="position-relative">
                                    <input id="your-password" type="password" class="form-control form--control" value="Password">
                                    <span class="password-show-hide fas fa-eye toggle-password fa-eye-slash" id="#your-password"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group remember-forgot">
                                <div class="form--check"> 
                                    <input class="form-check-input" type="checkbox" value="" id="policy">
                                    <label class="form-check-label" for="policy">@lang('Remember Me')</label>
                                </div>
                                <a href="#" class="forgot-password">@lang('Forgot password')</a>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <button type="submit" class="btn btn--base w-100">@lang('Sign In')</button>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="have-account">
                                <p class="have-account__text">@lang("Don't have any account yet?")<a href="{{ route('frontend.pages.registration') }}" class="have-account__link text--base">@lang('Create Account')</a></p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="other-option">
                                <span class="other-option__text">@lang('OR')</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <a href="#" class="btn btn-outline--dark w-100"><span class="icon"><img src="{{ asset('assets/images/icon-img/google.png') }}" alt=""></span> @lang('Sign Up With Google Account')</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection