@if(session('success'))
<div class="alert alert-success" role="status"><i class="fas fa-check-circle mr-2" aria-hidden="true"></i>{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="admin-errors alert alert-danger" role="alert"><strong><i class="fas fa-exclamation-circle mr-2" aria-hidden="true"></i>Veuillez corriger les erreurs du formulaire.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif