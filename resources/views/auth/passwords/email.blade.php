@extends('layouts.guest')

@section('title', 'Forgot password')

@section('content')
<p class="text-secondary mb-4">Enter your email address and we'll send you a link to reset your password.</p>

<form method="POST" action="{{ route('password.email') }}" novalidate>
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

    <div class="form-footer">
        <button type="submit" class="btn btn-primary w-100">Send reset link</button>
    </div>
</form>
@endsection

@section('below-card')
<div class="text-center text-secondary mt-3">
    <a href="{{ route('login') }}">Back to login</a>
</div>
@endsection
