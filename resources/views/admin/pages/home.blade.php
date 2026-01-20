@extends('admin.layouts.master')

@section('content')

<!-- ==================== Dashboard Start Here ==================== -->
<div class="dashboard position-relative">
    <div class="dashboard__inner flex-wrap">
        <!-- <div class="dashboard__left"> -->
        @include('admin.sections.sidebar')
        <!-- </div> -->
        <div class="dashboard__right">
            <!-- Dashboard Body End -->
            @yield('main-content')
            <!-- Dashboard Body End -->
        </div>
    </div>
</div>
<!-- ==================== Dashboard End Here ==================== -->

@endsection