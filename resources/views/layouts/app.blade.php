<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Training Institute')</title>
</head>
<body>
    @include('components.navbar')
    @if(session('success'))
    <p>{{ session('success') }}</p>
    @endif
    @yield('content')
</body>
</html>