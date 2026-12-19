@extends('layouts.guest')

@section('title', 'Verify your email address')

@section('content')
@if (session('resent'))
    <div class="alert alert-success" role="alert">A fresh verification link has been sent to your email address.</div>
@endif

<p class="text-secondary">Before continuing, please check your email for a verification link.</p>

<form method="POST" action="{{ route('verification.resend') }}">
    @csrf
    <div class="form-footer">
        <button type="submit" class="btn btn-primary w-100">Resend verification email</button>
    </div>
</form>
@endsection
