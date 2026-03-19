<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - OJTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        /* NAVBAR STYLES */
        .navbar-ojtms{
            background-color:#d32f2f;
            box-shadow: 0 2px 10px rgba(211,47,47,0.2);
        }

        .navbar-ojtms .nav-link{
            color:rgba(255,255,255,.9);
            font-weight:500;
        }

        .navbar-ojtms .nav-link:hover,
        .navbar-ojtms .nav-link.active{
            color:#ffffff;
            text-decoration:underline;
            text-underline-offset:4px;
        }

        .navbar-ojtms .navbar-brand{
            color:#ffffff;
            font-weight:bold;
            font-size:1.5rem;
        }

        /* BODY STYLES */
        body {
            background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1;
            padding: 20px;
        }

        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(211,47,47,.3);
            padding: 40px;
            max-width: 400px;
            width: 100%;
            border-top: 4px solid #d32f2f;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h1 {
            color: #d32f2f;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .login-header p {
            color: #666;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #d32f2f;
            box-shadow: 0 0 0 0.2rem rgba(211, 47, 47, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%);
            border: none;
            padding: 10px;
            font-weight: 600;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #b71c1c 0%, #d32f2f 100%);
            color: white;
        }
        .login-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .login-footer a {
            color: #d32f2f;
            text-decoration: none;
        }
        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-ojtms px-4">
        <a class="navbar-brand" href="/">OJTMS</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navMenu">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/#about">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/#announcements">Announcements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/#contact">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="/login" style="background:rgba(0,0,0,0.2); border-radius:5px; padding:5px 15px;">Login</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="login-wrapper">
        <div class="login-container">
            <div class="login-header">
                <h1><i class="bi bi-briefcase"></i> OJTMS</h1>
                <p>OJT Monitoring System</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <small>{{ $error }}</small>
                    @endforeach
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-login w-100">Login</button>
            </form>

            <div class="login-footer">
                <p><a href="/recover">Forgot password?</a></p>
            </div>

            <hr>

            <div style="text-align: center; font-size: 12px; color: #999;">
                <p><strong>Test Accounts:</strong></p>
                <p>Admin: admin1 / admin123<br>
                Faculty: faculty1 / faculty123<br>
                Student: student1 / student123</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
