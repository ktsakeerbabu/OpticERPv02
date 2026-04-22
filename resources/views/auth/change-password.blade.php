@extends('layouts.app')
@section('title', 'Change Password')

@section('content')
<div class="page-header animate-in">
    <div>
        <div class="page-title">Change Password</div>
        <div class="page-sub">Update your account security</div>
    </div>
</div>

<div style="max-width: 500px; margin: 0 auto;" class="animate-in">
    @if(session('success'))
        <div class="alert alert-success">
            <span>✅ {{ session('success') }}</span>
        </div>
    @endif

    <div class="card card-pad">
        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            
            <div class="field">
                <label>Current Password</label>
                <input type="password" name="current_password" required placeholder="Enter your current password">
                @error('current_password')
                    <span style="color:var(--c-red); font-size:11px; margin-top:4px; display:block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label>New Password</label>
                <input type="password" name="password" required placeholder="Enter new password (min 8 characters)">
                @error('password')
                    <span style="color:var(--c-red); font-size:11px; margin-top:4px; display:block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label>Confirm New Password</label>
                <input type="password" name="password_confirmation" required placeholder="Confirm your new password">
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Password</button>
            </div>
        </form>
    </div>
</div>
@endsection
