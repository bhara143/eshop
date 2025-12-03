<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">


        <title>
       @yield ('title')
        </title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet"  href="{{asset('assets/frontend/css/bootstrap.css')}}">
        <link rel="stylesheet"  href="{{asset('assets/frontend/css/bootstrap.min.css')}}">
        <link rel="stylesheet"  href="{{asset('assets/frontend/css/customs.css')}}">

        

        <link rel="stylesheet"  href="{{asset('assets/frontend/css/owl.carousel.min.css')}}">
        <link rel="stylesheet"  href="{{asset('assets/frontend/css/owl.theme.default.min.css')}}">


        <!-- Styles -->
    </head>
  <body>
    @include('layouts.frontnav')
     <div class="container">
      
            @yield('container')
    
      </div>      
</body>

<script src="{{asset('assets/frontend/js/jquery-3.7.1.min.js')}}"></script>
<script src="{{asset('assets/frontend/js/bootstrap.bundle.js')}}"></script>
  <script src="{{asset('assets/frontend/js/bootstrap.js')}}"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script src="{{asset('assets/frontend/js/owl.carousel.min.js')}}"></script>
<script src="{{asset('assets/frontend/js/customs.js')}}"></script>
<script src="{{asset('assets/frontend/js/checkout.js')}}"></script>



 
  @if(session('status'))
  <script>
swal("{{session('status')}}");
</script>
@endif
@yield('scripts')

  </html>
