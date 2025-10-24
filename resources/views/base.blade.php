<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        @yield('title')
    </title>
    <!-- fontawesome icon -->
    <link rel="stylesheet" href="{{asset('assets/fonts/fontawesome/css/fontawesome-all.min.css') }}">
    <!-- animation css -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/animation/css/animate.min.css') }}">
    <!-- vendor css -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    
    <!-- Section pour les styles supplémentaires -->
    @yield('styles')
</head>
<body>
    <!-- [ Pre-loader ] start -->
<div class="loader-bg">
    <div class="loader-track">
        <div class="loader-fill"></div>
    </div>
</div>
<!-- [ Pre-loader ] End -->

    
    @include('kinbizComponents.nav')

    @include('kinbizComponents.header')

    @yield('content')

    <script src="/assets/js/vendor-all.min.js"></script>

    <script src="/assets/plugins/bootstrap/js/bootstrap.min.js"></script>

    <script src="/assets/js/pcoded.min.js"></script>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser le template PCoded
            if (typeof $ !== 'undefined') {
                $('.pcoded-navbar').pcodedmenu({
                    themelayout: 'vertical',
                    MenuTrigger: 'hover',
                    SubMenuTrigger: 'hover',
                });
            }

            // Masquer le preloader
            setTimeout(function() {
                document.querySelector('.loader-bg').style.display = 'none';
            }, 500);
        });
    </script>
    <!-- Section pour les scripts supplémentaires -->
    @stack('scripts')
</body>
</html>