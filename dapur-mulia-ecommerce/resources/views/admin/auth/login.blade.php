<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Dapur Mulia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #FF7A00 0%, #E66E00 100%); min-height: 100vh; display: flex; align-items: center; }
        .login-card { background: white; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); padding: 40px; }
        .login-logo { text-align: center; margin-bottom: 30px; }
        .login-logo h3 { font-weight: 700; margin-top: 10px; }
        .form-control { border: 2px solid #eee; border-radius: 10px; padding: 12px; }
        .form-control:focus { border-color: #FF7A00; box-shadow: none; }
        .input-group-text { background: #FFF8F0; border: 2px solid #eee; color: #FF7A00; }
        .btn-primary { background: #FF7A00; border: none; padding: 12px; border-radius: 10px; font-weight: 600; }
        .btn-primary:hover { background: #E66E00; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="login-card">
                    <div class="login-logo">
                        <img src="{{ asset('images/logo.png') }}" alt="Dapur Mulia" height="60" onerror="this.style.display='none'">
                        <h3>Admin Dapur Mulia</h3>
                        <p class="text-muted">Silakan login untuk mengakses dashboard</p>
                    </div>
                    <form method="POST" action="{{ route('admin.login.submit') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email Admin</label>
                            <div class="input-group"><span class="input-group-text"><i class="fas fa-envelope"></i></span><input type="email" name="email" class="form-control" required placeholder="admin@dapurmulia.com"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group"><span class="input-group-text"><i class="fas fa-lock"></i></span><input type="password" name="password" class="form-control" required placeholder="Password"></div>
                        </div>
                        <div class="mb-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat Saya</label></div></div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg">Login</button>
                    </form>
                    @if($errors->any())
                    <div class="alert alert-danger mt-3">{{ $errors->first() }}</div>
                    @endif
                    <div class="text-center mt-3"><a href="{{ route('home') }}" class="text-muted"><i class="fas fa-arrow-left me-1"></i>Kembali ke Website</a></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

