<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        @yield('title')
    </title>
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

     <link rel="stylesheet" href="/assets/css/style.css">

    @yield('styles')
</head>

<body class="img js-fullheight" style="background-image: url(images/bg.jpg);">

    @yield('content')


   <script src="/assets/js/vendor-all.min.js"></script>

    <script src="/assets/plugins/bootstrap/js/bootstrap.min.js"></script>

    <script src="/assets/js/pcoded.min.js"></script>

    @stack('scripts')
</body>

</html>
