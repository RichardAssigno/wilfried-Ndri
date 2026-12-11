<style>
@layer theme, base, components, utilities;
@import url("{{ asset('admin-sgi/css/bootstrap.css') }}") layer(base);
@import url("{{ asset('admin-sgi/css/app.css') }}") layer(base);
</style>
@include('admin.layouts.logement-styles')
@include('admin.layouts.logement-crud-styles')
@if (app(\Illuminate\Foundation\Vite::class)->isRunningHot())
    @vite('resources/css/admin.css')
@else
    <link rel="stylesheet" href="{{ asset('admin-sgi/admin.css') }}?v={{ filemtime(public_path('admin-sgi/admin.css')) }}">
@endif

<link rel="stylesheet" href="{{ asset('admin-sgi/@fortawesome/fontawesome-free/css/fontawesome.css') }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/@fortawesome/fontawesome-free/css/solid.css') }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/select2/dist/css/select2.css') }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/select2-bootstrap4-theme/dist/select2-bootstrap4.css') }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/components.css') }}?v={{ filemtime(public_path('admin-sgi/components.css')) }}">

<link rel="stylesheet" href="{{ asset('admin-sgi/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/datatables.css') }}?v={{ filemtime(public_path('admin-sgi/datatables.css')) }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/sweetalert2/sweetalert2.min.css') }}?v={{ filemtime(public_path('admin-sgi/sweetalert2/sweetalert2.min.css')) }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/feedback.css') }}?v={{ filemtime(public_path('admin-sgi/feedback.css')) }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/housing.css') }}?v={{ filemtime(public_path('admin-sgi/housing.css')) }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/order-details.css') }}?v={{ filemtime(public_path('admin-sgi/order-details.css')) }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/testimonial-form.css') }}?v={{ filemtime(public_path('admin-sgi/testimonial-form.css')) }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/content-forms.css') }}?v={{ filemtime(public_path('admin-sgi/content-forms.css')) }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/stylistes.css') }}?v={{ filemtime(public_path('admin-sgi/stylistes.css')) }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/storefront-header.css') }}?v={{ filemtime(public_path('admin-sgi/storefront-header.css')) }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/guide.css') }}?v={{ filemtime(public_path('admin-sgi/guide.css')) }}">
<link rel="stylesheet" href="{{ asset('admin-sgi/topbar.css') }}?v={{ filemtime(public_path('admin-sgi/topbar.css')) }}">
