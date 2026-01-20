<header class="header" id="header">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <a class="navbar-brand logo" href="index.html"><img src="assets/images/logo/logo.png" alt=""></a>
            <button class="navbar-toggler header-button" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span id="hiddenNav"><i class="las la-bars"></i></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav nav-menu ms-auto align-items-lg-center">
                    <li class="nav-item header-access-button d-block d-lg-none text-end"> 
                        <a class="btn btn--base rounded account-btn" href="{{ route('frontend.pages.login') }}"><i class="icon-user"></i></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('frontend.pages.home') }}">@lang('Home')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('frontend.pages.home')}}#about">@lang('About')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('frontend.pages.home')}}#features">@lang('Features')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('frontend.pages.home')}}#pricing">@lang('Pricing')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('frontend.pages.home')}}#pricing">@lang('Benefit')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('frontend.pages.home')}}#beneficial">@lang('Beneficial')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('frontend.pages.home') }}#faq">@lang('Faq')</a>
                    </li>
                    <!-- <li class="nav-item dropdown">
                    <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"> Blog <span class="nav-item__icon"><i class="las la-angle-down"></i></span></a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-menu__list"><a class="dropdown-item dropdown-menu__link" href="blog.html">Blog</a></li>
                            <li class="dropdown-menu__list"><a class="dropdown-item dropdown-menu__link" href="#">Blog Details</a>
                            </li>
                        </ul>
                    </li>  -->
                    <li class="nav-item header-access-button"> 
                        <a class="btn btn--base rounded account-btn d-none d-lg-block" href="{{ route('frontend.pages.login') }}"><i class="icon-user"></i></a>
                        <a href="#" class="btn btn--base">@lang('Get Started Now')</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>