<div data-admin-feedback data-success="{{ session('success') }}" data-warning="{{ session('warning') }}" data-error="{{ session('error') }}" data-errors="{{ json_encode($errors->all()) }}" hidden></div>
<script src="{{ asset('admin-sgi/sweetalert2/sweetalert2.min.js') }}?v={{ filemtime(public_path('admin-sgi/sweetalert2/sweetalert2.min.js')) }}"></script>
<script src="{{ asset('admin-sgi/feedback.js') }}?v={{ filemtime(public_path('admin-sgi/feedback.js')) }}"></script>
@if(request()->is('admin', 'admin/*'))
<script src="{{ asset('admin-sgi/ajax-forms.js') }}?v={{ filemtime(public_path('admin-sgi/ajax-forms.js')) }}"></script>
@endif
