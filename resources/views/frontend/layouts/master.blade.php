<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ashthan Nursing Home Care</title>
    <!-- Main CSS File -->
    <link rel="stylesheet" href="{{ asset('/frontend') }}/css/styles.css">
</head>
<body>
    @include('frontend.partial.header')

    @yield('content')

    @include('frontend.partial.footer')

<!-- Main JS File -->
<script src="{{ asset('/frontend') }}/js/script.js"></script>

</body>
</html>
