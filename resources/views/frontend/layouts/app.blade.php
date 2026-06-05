<!DOCTYPE html>
<html lang="en">
@include('frontend.layouts.head')
<body>

   <!-- NAV -->
   @include('frontend.layouts.header')

   // Main Contents
   @yield('content')

   <!-- FOOTER -->
   @include('frontend.layouts.footer')

   <!-- SCRIPTS -->
   @include('frontend.layouts.scripts')

</body>
</html>
