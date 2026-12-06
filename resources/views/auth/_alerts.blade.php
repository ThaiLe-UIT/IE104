@if (session('status'))
    <div class="auth-alert success">{{ session('status') }}</div>
@endif
@foreach ($errors->all() as $error)
    <div class="auth-alert">{{ $error }}</div>
@endforeach
