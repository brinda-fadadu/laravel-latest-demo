@if(auth('customer')->check())
    <div class="navbar-tool nav-link dropdown d-sm-block {{ Session::get('direction') === 'rtl' ? 'mr-md-3' : 'ml-md-3' }}" style="display: block;">

        <div class="navbar-tool-text dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <img class="img-profile rounded-circle" alt=""
                 src="{{ getStorageImages(path: auth('customer')->user()->image_full_url, type: 'avatar') }}">

            {{ translate('hello') }}, {{ Str::limit(auth('customer')->user()->f_name, 10) }}

        </div>

        <div class="dropdown-menu user-account-dropdown-menu  dropdown-menu-{{ Session::get('direction') === 'rtl' ? 'left' : 'right' }}">
            <div class="dropdown-item">
                @include('layouts.front-end.partials.header._lang')
            </div>
            <a class="dropdown-item" href="{{ route('account-oder') }}">
                {{ translate('my_Order') }}
            </a>
            <a class="dropdown-item" href="{{ route('user-account') }}">
                {{ translate('my_Profile') }}
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="{{ route('customer.auth.logout') }}">
                {{ translate('logout') }}
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="{{ route('vendor.auth.registration.index') }}">
                <i class="fa fa-sign-in mr-2"></i> {{ translate('become_a_vendor') }}
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="{{ route('vendor.auth.login') }}">
                <i class="fa fa-user-circle mr-2"></i> {{ translate('vendor_login') }}
            </a>
        </div>
    </div>
@else
    <div class="navbar-tool nav-link dropdown d-sm-block {{ Session::get('direction') === 'rtl' ? 'mr-md-3' : 'ml-md-3' }}" style="display: block;">
        <a class="navbar-tool-icon-box dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="display: -webkit-box; text-align: left;">
            <img src="/themes/theme_f2u/public/assets/img/svg_icon/profile.svg" class="f2u-account" />
            {{ translate('Account') }}
        </a>
        <div class="dropdown-menu user-account-dropdown-menu dropdown-menu-{{ Session::get('direction') === 'rtl' ? 'left' : 'right' }}">
            <a class="dropdown-item" href="{{ route('customer.auth.login') }}">
                <i class="fa fa-sign-in mr-2"></i> {{ translate('sign_in') }}
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="{{ route('vendor.auth.login') }}">
                <i class="fa fa-user-circle mr-2"></i> {{ translate('vendor_login') }}
            </a>
        </div>
    </div>
@endif
