@if(config('services.google.client_id'))
    <a class="btn btn-line btn-block" style="margin-top:12px" href="{{ route('auth.google') }}">Continue with Google</a>
@endif
@if(config('services.facebook.client_id'))
    <a class="btn btn-line btn-block" style="margin-top:12px" href="{{ route('auth.facebook') }}">Continue with Facebook</a>
@endif
