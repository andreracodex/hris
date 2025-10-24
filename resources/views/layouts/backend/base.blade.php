<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @auth
        <meta name="description" content="{{ ($data[35]->value) }}">
        <meta name="keywords" content="{{ ($data[36]->value) }}">
        <meta name="author" content="{{ ($data[33]->value) }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    @endauth
    <link rel="icon" href="{{ asset('/assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('/assets/images/favicon.png') }}" type="image/x-icon">
    <title>{{ config('app.name', 'BMIS') }}</title>
    <!--Font-->
    {{-- <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet"> --}}

    <!-- Font Awesome-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/fontawesome.css') }}">
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/icofont.css') }}">
    <!-- Themify icon-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/themify.css') }}">
    <!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/flag-icon.css') }}">
    <!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/feather-icon.css') }}">
    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/owlcarousel.css') }}">

    {{-- Custom Styles --}}
    @yield('styles')
    {{-- End custom --}}

    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap.css') }}">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/style.css') }}">
    <link id="color" rel="stylesheet" href="{{ url('/assets/css/color-1.css') }}" media="screen">

    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/responsive.css') }}">
</head>

<body>



    <!-- Loader starts-->
    <div class="loader-wrapper">
        <div class="theme-loader">
            <div class="loader-p"></div>
        </div>
    </div>
    <!-- Loader ends-->

    <section>
        <div class="container-fluid p-0">
            @yield('content')
        </div>
    </section>

    <!-- page-wrapper Start-->
    @auth
        <!-- page-wrapper Start       -->
        <div class="page-wrapper compact-wrapper" id="pageWrapper">

            {{-- Header --}}
            @include('layouts.backend.components.header')
            {{-- End Header --}}

            <!-- Page Body Start-->
            <div class="page-body-wrapper horizontal-menu">
                {{-- Sidebar Start --}}
                @include('layouts.backend.components.sidebar')
                {{-- Sidebar End --}}

                <div class="page-body">
                    <!-- Container-fluid starts-->
                    <div class="container-fluid dashboard-default-sec">
                        @yield('isi')
                    </div>
                    <!-- Container-fluid Ends-->
                </div>
                @include('layouts.backend.components.footer')
            </div>
        </div>
    @endauth

    {{-- Toast and Jquery --}}
    <script src="{{ asset('/assets/js/jquery-3.6.4.min.js') }}"></script>
    <script src="{{ asset('/assets/js/notify/notify.min.js') }}"></script>
    {{-- flash --}}
    @include('layouts.flash')
    @stack('script')

    <!-- feather icon js-->
    <script src="{{ asset('/assets/js/icons/feather-icon/feather.min.js') }}"></script>
    <script src="{{ asset('/assets/js/icons/feather-icon/feather-icon.js') }}"></script>

    <!-- Bootstrap js-->
    <script src="{{ asset('/assets/js/bootstrap/popper.min.js') }}"></script>
    <script src="{{ asset('/assets/js/bootstrap/bootstrap.min.js') }}"></script>

    <!-- Theme js-->
    <script src="{{ asset('/assets/js/script.js') }}"></script>
    <script type="text/javascript">
        var url = "{{ route('change') }}";
        $(".changelang").change(function(){
            window.location.href = url + "?lang="+ $(this).val();
            console.log(window.location.href);
        });
    </script>
    @auth
        <script src="{{ asset('/assets/js/sidebar-menu.js') }}"></script>
        <script src="{{ asset('/assets/js/config.js') }}"></script>
        <script src="{{ asset('/assets/js/theme-customizer/customizer.js') }}"></script>
    @endauth



</body>

</html>
