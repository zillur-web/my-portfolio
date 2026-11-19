<!DOCTYPE html>
<html lang="en">
@include('frontend.layouts.head')
<body @class(['is-editing' => $editing ?? false])>
   @if ($editing ?? false)
      @include('frontend.partials.editor-bar')
   @endif

   <!-- NAV -->
   @include('frontend.layouts.header')

   <main>
   @yield('content')
   </main>

   <!-- FOOTER -->
   @include('frontend.layouts.footer')

   @include('frontend.layouts.dock')

   <!-- SCRIPTS -->
   @include('frontend.layouts.scripts')

</body>
</html>
