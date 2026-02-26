<div class="sidebar-menu flex-between">
    <div class="sidebar-menu__inner">
        <span class="sidebar-menu__close d-xl-none d-block">
            <i class="fas fa-times"></i>
        </span>

        <!-- Sidebar Logo -->
        <div class="sidebar-logo">
            <a href="{{ route('admin.pages.home') }}" class="sidebar-logo__link">
                <img src="{{ asset('assets/images/logo/logo.png')}}" alt="Logo">
            </a>
        </div>

        <!-- Sidebar Menu -->
        <ul class="sidebar-menu-list">

            <!-- Manage Content (Main Menu) -->
            <li class="sidebar-menu-list__item">
                <a class="sidebar-menu-list__link d-flex justify-content-between align-items-center"
                   data-bs-toggle="collapse"
                   href="#manageContentMenu"
                   role="button"
                   aria-expanded="false"
                   aria-controls="manageContentMenu">
                    <div>
                        <span class="icon"><i class="icon-setting"></i></span>
                        <span class="text">Manage Content</span>
                    </div>
                    <i class="fas fa-chevron-down"></i>
                </a>

                <!-- Sub Menu -->
                <div class="collapse" id="manageContentMenu">
                    <ul class="sidebar-submenu-list ps-4 mt-2">
                        <li class="sidebar-submenu-list__item">
                            <a href="{{ route('admin.pages.about') }}" class="sidebar-submenu-list__link text-light">
                                About
                            </a>
                        </li>
                        <li class="sidebar-submenu-list__item">
                            <a href="{{ route('admin.pages.banner') }}" class="sidebar-submenu-list__link text-light">
                                Banner
                            </a>
                        </li>
                        <li class="sidebar-submenu-list__item">
                            <a href="{{ route('admin.pages.beneficial') }}" class="sidebar-submenu-list__link text-light">
                                Beneficial
                            </a>
                        </li>
                        <li class="sidebar-submenu-list__item">
                            <a href="{{ route('admin.pages.benefit') }}" class="sidebar-submenu-list__link text-light">
                                Benefit
                            </a>
                        </li>
                        <li class="sidebar-submenu-list__item">
                            <a href="{{ route('admin.pages.coverage') }}" class="sidebar-submenu-list__link text-light">
                                Coverage
                            </a>
                        </li>

                        <li class="sidebar-submenu-list__item">
                            <a href="{{ route('admin.pages.faq') }}" class="sidebar-submenu-list__link text-light">
                                FAQ
                            </a>
                        </li>

                        <li class="sidebar-submenu-list__item">
                            <a href="{{ route('admin.pages.feature') }}" class="sidebar-submenu-list__link text-light">
                                Feature
                            </a>
                        </li>

                        <li class="sidebar-submenu-list__item">
                            <a href="{{ route('admin.pages.pricing') }}" class="sidebar-submenu-list__link text-light">
                                Pricing
                            </a>
                        </li>

                        <li class="sidebar-submenu-list__item">
                            <a href="{{ route('admin.pages.testimonials') }}" class="sidebar-submenu-list__link text-light">
                                Testimonials
                            </a>
                        </li>

                        <li class="sidebar-submenu-list__item">
                            <a href="{{ route('admin.pages.video') }}" class="sidebar-submenu-list__link text-light">
                                Video
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Logout -->
            <li class="sidebar-menu-list__item mt-3">
                <a href="#" class="sidebar-menu-list__link">
                    <span class="icon"><i class="icon-logout"></i></span>
                    <span class="text">Log Out</span>
                </a>
            </li>

        </ul>
    </div>
</div>
