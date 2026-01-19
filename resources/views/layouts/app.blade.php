<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <meta name="description" content="Complaint Management System - Easily register and track complaints online." />
      <meta name="author" content="" />
      <title>@yield('title', 'ResolveX - Complaint Management System')</title>
      <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
      <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
      <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet" />
      @yield('styles')
   </head>
   <body>
      @include('includes.header')
      
      @yield('content')
      
      @include('includes.footer')
      
      <!-- Scripts -->
      <script src="{{ asset('assets/js/jquery.js') }}"></script>
      <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
      <script>
        // Add smooth scrolling to all links
        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
          anchor.addEventListener("click", function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute("href"));
            if (target) {
                target.scrollIntoView({
                behavior: "smooth",
                });
            }
          });
        });
      </script>
      @yield('scripts')
   </body>
</html>
