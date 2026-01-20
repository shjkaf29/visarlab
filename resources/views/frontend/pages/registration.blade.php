@extends('frontend.layouts.master')

@section('main-content')
<section class="account">
    <div class="account__inner">
        <div class="account__left">
            <div class="account__thumb">
                <img src="{{ asset('assets/images/thumbs/account-thumb.png')}}" alt="">
            </div>
        </div>
        <div class="account__right">
            <div class="account__content">
                <a class="navbar-brand logo" href="#"><img src="{{ asset('assets/images/logo/logo.png') }}" alt="logo"></a>
                <form action="#" method="POST" class="account__form">
                    <h6 class="title">@lang('Create Account')</h6>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="name" class="form--label required">@lang('Username')</label>
                                <input type="text" class="form--control" id="name" placeholder="Write username">
                            </div>
                        </div>
                        <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="email" class="form--label required">@lang('Email Address')</label>
                                    <input type="text" class="form--control" id="email" placeholder="Write email">
                                </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form--label required">@lang('Country')</label>      
                                <select class="select form--control">
                                    <option>@lang('Select Country')</option>
                                    <option>@lang('Spain')</option>
                                    <option>@lang('USA')</option>
                                    <option>@lang('Bangladesh')</option> 
                                    <option>@lang('France')</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form--label">@lang('Phone Number')</label>  
                                <div class="input-group">
                                    <span class="input-group-text mobile-code">@lang('+880')</span>
                                    <input type="hidden" name="mobile_code" value="880">
                                    <input type="hidden" name="country_code" value="BD">
                                    <input class="form-control form--control checkUser" type="number" name="mobile" value="" placeholder="Mobile">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="your-password" class="form--label required">@lang('Password')</label>
                                <div class="position-relative">
                                    <input id="your-password" type="password" class="form-control form--control" value="Password">
                                    <span class="password-show-hide fas fa-eye toggle-password fa-eye-slash" id="#your-password"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="your-password" class="form--label required">@lang('Confirm Password')</label>
                                <div class="position-relative">
                                    <input id="your-password2" type="password" class="form-control form--control" value="Password">
                                    <span class="password-show-hide fas fa-eye toggle-password fa-eye-slash" id="#your-password2"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <div class="form--check">
                                    <input class="form-check-input" type="checkbox" value="" id="policy">
                                    <label class="form-check-label" for="policy"> @lang('I agree with Licences Info,') 
                                        <a href="#" class="link"> @lang('Terms of Service ,')</a> 
                                        <a href="#" class="link">@lang('Privacy Policy')</a> 
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <button type="submit" class="btn btn--base w-100">@lang('Sign Up')</button>
                            </div>

                        </div>
                        <div class="col-12">
                            <div class="have-account">
                                <p class="have-account__text">@lang('Already have an account?') <a href="{{ route('frontend.pages.login') }}" class="have-account__link text--base">@lang('Sign In')</a></p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="other-option">
                                <span class="other-option__text">@lang('OR')</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <a href="#" class="btn btn-outline--dark w-100"><span class="icon"><img src="{{ asset('assets/images/icon-img/google.png') }}" alt=""></span>@lang(' Sign Up With Google Account')</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection