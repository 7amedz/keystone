@extends('layouts.guest')

@section('title', 'Login to your account')

@section('content')
<form method="POST" action="{{ route('login') }}" autocomplete="off" novalidate>
    @csrf

    <div class="mb-3">
        <label class="form-label" for="email">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               required autocomplete="email" autofocus>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-2">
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
               required autocomplete="current-password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-2">
        <label class="form-check">
            <input type="checkbox" class="form-check-input" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <span class="form-check-label">Remember me</span>
        </label>
    </div>

    <div class="form-footer">
        <button type="submit" class="btn btn-primary w-100">Sign in</button>
    </div>
</form>
@endsection
