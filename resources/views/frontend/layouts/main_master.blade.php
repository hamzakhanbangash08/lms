@include('frontend.layouts.head')
@include('frontend.layouts.header')
@include('frontend.layouts.sidebar')
{{-- @include('frontend.layouts.student-sidebar')
@include('frontend.layouts.teacher-sidebar') --}}
@yield('content')
@include('frontend.layouts.footer')
@include('frontend.layouts.script')
