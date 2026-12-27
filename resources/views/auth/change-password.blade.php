@extends('layouts.portal')

@section('title', 'Change Password')
@section('subtitle', 'Use at least 8 characters with letters and numbers.')

@section('content')
<div class="card" style="max-width:520px">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('account.password.update') }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="current_password">Current password</label>
                <input type="password" id="current_password" name="current_password" class="form-control" required autocomplete="current-password">
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">New password</label>
                <input type="password" id="password" name="password" class="form-control" required autocomplete="new-password">
                <div class="form-text">At least 8 characters with letters and numbers.</div>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password_confirmation">Confirm new password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required autocomplete="new-password">
            </div>
            <button class="btn btn-primary">Update password</button>
        </form>
    </div>
</div>
@endsection
