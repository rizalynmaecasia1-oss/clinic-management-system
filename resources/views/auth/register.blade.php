@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="card" style="max-width:420px;margin:auto">
    <h2>Patient Registration</h2>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Full name</label>
        <input id="name" name="name" value="{{ old('name') }}" required maxlength="100">
        @error('name')<div class="err">{{ $message }}</div>@enderror
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email')<div class="err">{{ $message }}</div>@enderror
        <label for="password">Password (min 12, upper/lower, number, symbol)</label>
        <input id="password" type="password" name="password" required>
        @error('password')<div class="err">{{ $message }}</div>@enderror
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>
        <p><button type="submit">Register</button></p>
    </form>
</div>
@endsection
