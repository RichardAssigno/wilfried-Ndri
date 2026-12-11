{{-- Feedback is rendered exclusively by SweetAlert2. --}}
@if($errors->any())
<div class="admin-errors" data-form-errors="{{ json_encode($errors->all()) }}" hidden></div>
@endif
