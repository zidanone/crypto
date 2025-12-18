@php
    $pages = App\Models\Menu::with(['items', 'menuItems'])->where('slug','header-menu')->first();
@endphp

<div class="header-main-area">
    <div class="header" id="header">
        <div class="container position-relative">
            <div class="header-wrapper">
                <i class="fa-sharp fa-solid fa-bars-staggered ham__menu" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasExample" aria-controls="offcanvasExample"></i>

                <div class="header-menu-wrapper align-items-center d-flex">
                    <div class="logo-wrapper">
                        <a href="{{ route('home') }}" class="normal-logo" id="normal-logo">
                            <img src="{{ siteLogo( null, $general->active_template == 'default' ? true : false)}}" alt="logo">
                        </a>
                    </div>
                </div>


                <div class="menu--wrap d-flex align-items-center gap--72">
                    <div class="menu-list-wrapper">
                        <ul class="main-menu">
                            @if($pages)
                                @foreach($pages->items as $k => $data)
                                    @if($data->link_type == 2)
                                        <li class="nav-item">
                                            <a href="{{ $data->url ?? '' }}" target="_blank" class="nav-link">{{__($data->title)}}</a>
                                        </li>
                                    @else
                                        <li class="nav-item {{ route('pages',[$data->url]) == url()->current() ? 'active' : null }}">
                                            <a href="{{route('pages',[$data->url])}}" class="nav-link">{{__($data->title)}}</a>
                                        </li>
                                    @endif
                                @endforeach
                            @endif
                        </ul>
                    </div>

                    <ul class="login-lng d-flex align-items-center gap-3">
                        <li class="language">
                            <div class="language-box">
                                <i class="fa-solid fa-globe"></i>
                                <select class="select language-select form--control p-0 border-0 text--white">
                                    @foreach ($languages as $lang)
                                        <option value="{{ $lang->code }}"
                                            @if (Session::get('lang') == $lang->code) selected @endif> {{ __($lang->name) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </li>
                        @auth
                            <li class="loin-btn--wrap">
                                <a class="btn btn--base text--black" href="{{ route('user.home') }}">@lang('Dashboard')</a>
                            </li>
                        @else
                            <li class="loin-btn--wrap">
                                <a class="btn btn--base text--black" href="{{ route('user.login') }}">
                                    <i class="fa-solid fa-arrow-right-to-bracket"></i> @lang('Sign in')</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

