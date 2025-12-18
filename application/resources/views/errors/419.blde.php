<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> {{ $general->siteName(__('419')) }}</title>
    <link rel="shortcut icon" type="image/png" href="{{ siteFavicon( $general->active_template == 'default' ? true : false)}}">
    <link rel="stylesheet" href="{{ asset('assets/common/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{asset('assets/admin/css/bootstrap-toggle.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/common/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/common/css/line-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue . 'css/main.css')}}">
</head>

<body>
    <section class="error--page">
        <div class="container">
            <div class="row gy-5 justify-content-center align-items-center">
                <div class="col-lg-6">
                    <div class="error-wrap text-start">
                        <div class="error--text">
                            <span>4</span>
                            <span>1</span>
                            <span>9</span>
                        </div>
                        <h2 class="title mb-3">@lang('Page Expired')</h2>
                        <p class="desc">@lang("The page has expired.")
                            <a href="{{ route('home') }}">@lang('Try something else?')</a>
                        </p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="thumb--wrap">
                        <img src="{{getImage(getFilePath('common').'/'.'404.png')}}" alt="...">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="{{asset('assets/common/js/jquery-3.7.1.min.js')}}"></script>
    <script src="{{asset('assets/common/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/popper.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/main.js') }}"></script>
</body>

</html>
