<!DOCTYPE html>
<html>
<head>
    <title>Login Admin - Ngopi Kuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px 28px 28px 28px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
            width: 100%;
            max-width: 350px;
        }
        .login-title {
            font-weight: bold;
            color: #2563eb;
            text-align: center;
            margin-bottom: 22px;
        }
        .login-card .btn-primary {
            background: #2563eb;
            border: none;
        }
        .login-card .btn-primary:hover {
            background: #1746a0;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="login-title mb-3">Login Admin</h3>
    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif
    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required autofocus placeholder="Email">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Password">
        </div>
        <button type="submit" class="btn btn-primary w-100">Masuk</button>
    </form>
</div>

</body>
</html>
