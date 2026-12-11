{{-- Modal requests only need the content; the parent admin already loaded the shell/assets. --}}
<div id="admin-page-content">
    <x-admin.alert/>
    @yield('content')
    <div data-admin-feedback data-success="{{ session('success') }}" hidden></div>
</div>
