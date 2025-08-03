<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Swan Application">
    <meta name="author" content="CodeHunger Pvt Ltd.">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="shortcut icon" href="{{ getConfig('config_app_favicon_icon') ?? '' }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | {{ getConfig('config_app_name') ?? '' }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}" />
    @stack('styles')
</head>

<body data-theme="colored" data-layout="fluid" data-sidebar-position="left" data-sidebar-layout="default">
    @if (Request::url() == url('/login') || Request::url() == url('/'))
        @yield('auth')
    @else
        <div class="wrapper">
            @include('admin.layouts.sidebar')
            <div class="main">
                @include('admin.layouts.header')
                <main class="content">
                    <div class="container-fluid p-0">
                        @yield('content')
                    </div>
                </main>
                @include('admin.layouts.footer')
            </div>
        </div>
    @endif
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
    @if ($message = Session::get('success'))
        <script>
            $(function() {
                window.notyf.open({
                    type: "default",
                    message: "{{ $message }}",
                    duration: 10000,
                    ripple: true,
                    dismissible: false,
                    position: {
                        x: "right",
                        y: "top"
                    }
                });
            });
        </script>
    @endif
    @if ($message = Session::get('error'))
        <script>
            $(function() {
                window.notyf.open({
                    type: "danger",
                    message: "{{ $message }}",
                    duration: 10000,
                    ripple: true,
                    dismissible: false,
                    position: {
                        x: "right",
                        y: "top"
                    }
                });
            });
        </script>
    @endif
</body>

</html>
