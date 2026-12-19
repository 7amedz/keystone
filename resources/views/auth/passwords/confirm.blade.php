@extends('layouts.guest')

@section('title', 'Confirm password')

@section('content')
<p class="text-secondary mb-4">Please confirm your password before continuing.</p>

<form method="POST" action="{{ route('password.confirm') }}" novalidate>
    @csrf

    <div class="mb-3">
        <label class="form-label" for="password">
            Password
            @if (Route::has('password.request'))
                <span class="form-label-description">
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                </span>
            @endif
        </label>
        <input id="password" type="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               required autocomplete="current-password" autofocus>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-footer">
        <button type="submit" class="btn btn-primary w-100">Confirm password</button>
    </div>
</form>
@endsection
