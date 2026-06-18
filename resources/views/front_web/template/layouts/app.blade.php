<!DOCTYPE html>
<html lang="en">

<head>

    <!-- metas -->
    <meta charset="utf-8">
    <meta name="author" content="" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="keywords" content="" />
    <meta name="description" content="" />

    <!-- title  -->
    <title>iYouth</title>

    <!-- favicon -->
    <link rel="shortcut icon" href="img/logos/favicon.png">
    <link rel="apple-touch-icon" href="img/logos/apple-touch-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="72x72" href="img/logos/apple-touch-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="114x114" href="img/logos/apple-touch-icon-114x114.png">

    <!-- plugins -->
    <link rel="stylesheet" href="{{ asset('template/css/plugins.css') }}">

    <!-- revolution slider css -->
    <link rel="stylesheet" href="{{ asset('template/css/rev_slider/settings.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/rev_slider/layers.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/rev_slider/navigation.css') }}">

    <!-- quform css -->
    <link rel="stylesheet" href="{{ asset('template/quform/css/base.css') }}">

    <!-- search css -->
    <link rel="stylesheet" href="{{ asset('template/search/search.css') }}">

    <!-- theme core css -->
    <link href="{{ asset('template/css/styles.css') }}" rel="stylesheet">

</head>

@include('front_web.template.layouts.header')


<body>

    <!-- PAGE LOADING
    ================================================== -->
    <div id="preloader"></div>


    <!-- MAIN WRAPPER
    ================================================== -->
    <div class="main-wrapper">


        @yield('content')

        @include('front_web.template.layouts.footer')


        <!-- BUY TEMPLATE
    ================================================== -->
        <div class="buy-theme alt-font d-none d-lg-inline-block"><a
                href="https://wrapbootstrap.com/theme/fabrex-multipurpose-business-admin-WB0C89H44" target="_blank"><i
                    class="fas fa-cart-plus"></i><span>Buy Template</span></a></div>

        <div class="all-demo alt-font d-none d-lg-inline-block"><a href="https://www.chitrakootweb.com/contact.html"
                target="_blank"><i class="far fa-envelope"></i><span>Quick Question?</span></a></div>

        <!-- SCROLL TO TOP
    ================================================== -->
        <a href="#!" class="scroll-to-top"><i class="fas fa-angle-up" aria-hidden="true"></i></a>

        <!-- all js include start -->

        <!-- jQuery -->
        <script src="{{ asset('template/js/jquery.min.js') }}"></script>

        <!-- popper js -->
        <script src="{{ asset('template/js/popper.min.js') }}"></script>

        <!-- bootstrap -->
        <script src="{{ asset('template/js/bootstrap.min.js') }}"></script>

        <!-- core.min.js -->
        <script src="{{ asset('template/js/core.min.js') }}"></script>

        <!-- search -->
        <script src="{{ asset('template/search/search.js') }}"></script>

        <!-- revolution slider js files start -->
        <script src="{{ asset('template/js/rev_slider/jquery.themepunch.tools.min.js') }}"></script>
        <script src="{{ asset('template/js/rev_slider/jquery.themepunch.revolution.min.js') }}"></script>
        <script src="{{ asset('template/js/rev_slider/extensions/revolution.extension.actions.min.js') }}"></script>
        <script src="{{ asset('template/js/rev_slider/extensions/revolution.extension.carousel.min.js') }}"></script>
        <script src="{{ asset('template/js/rev_slider/extensions/revolution.extension.kenburn.min.js') }}"></script>
        <script src="{{ asset('template/js/rev_slider/extensions/revolution.extension.layeranimation.min.js') }}"></script>
        <script src="{{ asset('template/js/rev_slider/extensions/revolution.extension.migration.min.js') }}"></script>
        <script src="{{ asset('template/js/rev_slider/extensions/revolution.extension.navigation.min.js') }}"></script>
        <script src="{{ asset('template/js/rev_slider/extensions/revolution.extension.parallax.min.js') }}"></script>
        <script src="{{ asset('template/js/rev_slider/extensions/revolution.extension.slideanims.min.js') }}"></script>
        <script src="{{ asset('template/js/rev_slider/extensions/revolution.extension.video.min.js') }}"></script>

        <!-- theme core scripts -->
        <script src="{{ asset('template/js/main.js') }}"></script>

        <!-- quform plugins js -->
        <script src="{{ asset('template/quform/js/plugins.js') }}"></script>

        <!-- quform scripts js -->
        <script src="{{ asset('template/quform/js/scripts.js') }}"></script>

        <!-- all js include end -->

</body>

</html>
