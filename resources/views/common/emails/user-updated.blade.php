<!DOCTYPE html>
<html>
<head>
    <title>Account Update Notification</title>
</head>
<body>
    <h2>Hello, {{ $user->name }}!</h2>

    <p>Your account information has been updated.</p>

    {{-- Show new email if it was changed --}}
    @if($emailChanged ?? false)
        <p><strong>Your new email:</strong> {{ $user->email }}</p>
    @endif

    {{-- Show new password if it was changed --}}
    @if($password ?? false)
        <p><strong>Your new password:</strong> {{ $password }}</p>
    @endif

    <p>
        You can log in to your dashboard here: 
        <a href="{{ config('app.url') . '/user/login' }}">Login</a>
    </p>

    <p>If you did not make these changes, please contact support immediately.</p>
</body>
</html>