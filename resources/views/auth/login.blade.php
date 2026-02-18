<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LibraryMS</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Inter',sans-serif;
            min-height:100vh;
            background:linear-gradient(135deg,#0f0c29,#302b63,#24243e);
            display:flex; align-items:center; justify-content:center;
        }
        .auth-container { display:flex; width:900px; max-width:96vw; min-height:560px; border-radius:24px; overflow:hidden; box-shadow:0 30px 80px rgba(0,0,0,0.4); }
        .auth-left {
            flex:1; background:linear-gradient(135deg,#4f46e5,#06b6d4);
            padding:50px 40px; display:flex; flex-direction:column; justify-content:center;
        }
        .auth-left h1 { font-size:36px; font-weight:700; color:#fff; margin-bottom:12px; }
        .auth-left p { color:rgba(255,255,255,0.8); font-size:15px; line-height:1.7; margin-bottom:32px; }
        .features { list-style:none; }
        .features li { display:flex; align-items:center; gap:12px; color:rgba(255,255,255,0.9); font-size:14px; margin-bottom:14px; }
        .features li i { width:32px; height:32px; background:rgba(255,255,255,0.2); border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:13px; }
        .auth-right { width:420px; background:#fff; padding:50px 40px; display:flex; flex-direction:column; justify-content:center; }
        .auth-right h2 { font-size:26px; font-weight:700; color:#1e293b; margin-bottom:6px; }
        .auth-right p { color:#64748b; font-size:14px; margin-bottom:32px; }
        .form-group { margin-bottom:18px; }
        label { display:block; font-size:13px; font-weight:500; color:#374151; margin-bottom:6px; }
        .input-wrap { position:relative; }
        .input-wrap i { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:15px; }
        input {
            width:100%; padding:12px 14px 12px 42px; border:1.5px solid #e2e8f0;
            border-radius:10px; font-size:14px; font-family:inherit; outline:none; transition:0.2s;
        }
        input:focus { border-color:#4f46e5; box-shadow:0 0 0 3px rgba(79,70,229,0.1); }
        .btn-login {
            width:100%; padding:13px; background:linear-gradient(135deg,#4f46e5,#6366f1);
            color:#fff; border:none; border-radius:10px; font-size:15px; font-weight:600;
            cursor:pointer; transition:0.2s; margin-top:8px;
        }
        .btn-login:hover { transform:translateY(-1px); box-shadow:0 8px 20px rgba(79,70,229,0.4); }
        .auth-links { text-align:center; margin-top:20px; font-size:14px; color:#64748b; }
        .auth-links a { color:#4f46e5; font-weight:500; text-decoration:none; }
        .alert { padding:12px 16px; border-radius:10px; margin-bottom:18px; font-size:13px; background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
        @media(max-width:700px) { .auth-left{display:none;} .auth-right{width:100%;} }
    </style>
</head>
<body>
<div class="auth-container">
    <div class="auth-left">
        <h1><i class="fas fa-book-open" style="font-size:40px;margin-bottom:16px;display:block;"></i>LibraryMS</h1>
        <p>Your complete digital library management system. Access thousands of books, articles, and research papers.</p>
        <ul class="features">
            <li><i class="fas fa-book"></i> Thousands of Books & Articles</li>
            <li><i class="fas fa-chart-line"></i> Track Your Reading Progress</li>
            <li><i class="fas fa-lightbulb"></i> Personalized Recommendations</li>
            <li><i class="fas fa-paper-plane"></i> Request New Books</li>
        </ul>
    </div>
    <div class="auth-right">
        <h2>Welcome Back</h2>
        <p>Sign in to your library account</p>
        @if($errors->any())
            <div class="alert"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>Username or Email</label>
                <div class="input-wrap">
                    <i class="fas fa-user"></i>
                    <input type="text" name="login" placeholder="Enter username or email" value="{{ old('login') }}" required>
                </div>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Enter password" required>
                </div>
            </div>
            <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Sign In</button>
        </form>
        <div class="auth-links">
            Don't have an account? <a href="{{ route('register') }}">Register here</a>
        </div>
    </div>
</div>
</body>
</html>
