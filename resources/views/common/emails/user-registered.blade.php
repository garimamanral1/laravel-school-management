<!DOCTYPE html>
<html>
<head>
    <title>Welcome Email</title>
</head>
<body>
    <h2>Hello, {{ $user->name }}!</h2>
    <p>Welcome to our platform. Your account has been successfully created.</p>

    <p><strong>Your login credentials:</strong></p>
    <ul>
        <li>Email: {{ $user->email }}</li>
        <li>Password: {{ $password }}</li> 
    </ul>

    <p>You can log in to your dashboard here: <a href="{{ route('user.login') }}">Login</a></p>

    <p>Thank you for joining us!</p>
</html><a href="{{ config('app.url') . '/user/login' }}">Login</a>