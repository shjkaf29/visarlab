@extends('frontend.layouts.master')

@section('main-content')

<!-- ==================== Header Start Here ==================== -->
@include('frontend.partials.header')
<!-- ==================== Header End Here ==================== -->

<!--========================== Banner Section Start ==========================-->
@include('frontend.pages.sections.banner')
<!--========================== Banner Section End ==========================-->

<!--========================== Coverage Section Start ==========================-->
@include('frontend.pages.sections.coverage')
<!--========================== Coverage Section End ==========================-->
<!--========================== About Section Start ==========================-->
@include('frontend.pages.sections.about')
<!--========================== About Section End ==========================-->

<!--========================== Feature Section Start ==========================-->
@include('frontend.pages.sections.feature')
<!--========================== Feature Section End ==========================-->

<!--========================== Video Section Start ==========================-->
@include('frontend.pages.sections.video')
<!--========================== Video Section End ==========================-->

<!--========================== Pricing Section Start ==========================-->
@include('frontend.pages.sections.pricing')
<!--========================== Pricing Section End ==========================-->

<!--========================== Benefit Section Start ==========================-->
@include('frontend.pages.sections.benefit')
<!--========================== Benefit Section End ==========================-->

<!--========================== Beneficial Section Start ==========================-->
@include('frontend.pages.sections.beneficial')
<!--========================== Beneficial Section End ==========================-->

<!--========================== Testimonials Section Start ==========================-->
@include('frontend.pages.sections.testimonials')
<!--========================== Testimonials Section End ==========================-->
<!--========================== FAQ's Section Start ==========================-->
@include('frontend.pages.sections.faq')
<!--========================== FAQ's Section End ==========================-->

<!-- ==================== Footer Start Here ==================== -->
@include('frontend.partials.footer')
<!-- ==================== Footer End Here ==================== -->
@endsection