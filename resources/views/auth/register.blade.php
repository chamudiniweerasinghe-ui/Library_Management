<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LibraryMS</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; min-height:100vh; background:linear-gradient(135deg,#0f0c29,#302b63,#24243e); display:flex; align-items:center; justify-content:center; padding:20px; }
        .auth-container { display:flex; width:900px; max-width:96vw; border-radius:24px; overflow:hidden; box-shadow:0 30px 80px rgba(0,0,0,0.4); }
        .auth-left { flex:1; background:linear-gradient(135deg,#059669,#06b6d4); padding:50px 40px; display:flex; flex-direction:column; justify-content:center; }
        .auth-left h1 { font-size:32px; font-weight:700; color:#fff; margin-bottom:12px; }
        .auth-left p { color:rgba(255,255,255,0.85); font-size:15px; line-height:1.7; }
        .steps { margin-top:30px; }
        .step { display:flex; gap:14px; margin-bottom:20px; align-items:flex-start; }
        .step-num { width:32px; height:32px; border-radius:50%; background:rgba(255,255,255,0.25); color:#fff; font-weight:700; display:flex; align-items:center; justify-content:center; font-size:14px; flex-shrink:0; }
        .step-text { color:rgba(255,255,255,0.9); font-size:14px; padding-top:6px; }
        .auth-right { width:460px; background:#fff; padding:40px; overflow-y:auto; }
        .auth-right h2 { font-size:24px; font-weight:700; color:#1e293b; margin-bottom:4px; }
        .auth-right p { color:#64748b; font-size:14px; margin-bottom:24px; }
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        .form-group { margin-bottom:16px; }
        label { display:block; font-size:13px; font-weight:500; color:#374151; margin-bottom:5px; }
        .input-wrap { position:relative; }
        .input-wrap i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:14px; }
        input, select { width:100%; padding:11px 12px 11px 38px; border:1.5px solid #e2e8f0; border-radius:10px; font-size:14px; font-family:inherit; outline:none; transition:0.2s; }
        input:focus, select:focus { border-color:#4f46e5; box-shadow:0 0 0 3px rgba(79,70,229,0.1); }
        .genres { display:flex; flex-wrap:wrap; gap:8px; margin-top:4px; }
        .genre-tag { padding:6px 14px; border:1.5px solid #e2e8f0; border-radius:20px; font-size:12px; cursor:pointer; transition:0.2s; }
        .genre-tag:hover, .genre-tag.selected { background:#4f46e5; color:#fff; border-color:#4f46e5; }
        .btn-register { width:100%; padding:13px; background:linear-gradient(135deg,#059669,#06b6d4); color:#fff; border:none; border-radius:10px; font-size:15px; font-weight:600; cursor:pointer; transition:0.2s; margin-top:8px; }
        .btn-register:hover { transform:translateY(-1px); box-shadow:0 8px 20px rgba(5,150,105,0.4); }
        .auth-links { text-align:center; margin-top:16px; font-size:14px; color:#64748b; }
        .auth-links a { color:#4f46e5; font-weight:500; text-decoration:none; }
        .alert { padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:13px; background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
        @media(max-width:700px) { .auth-left{display:none;} .auth-right{width:100%;} .grid-2{grid-template-columns:1fr;} }
    </style>
</head>
<body>
<div class="auth-container">
    <div class="auth-left">
        <h1><i class="fas fa-user-plus" style="margin-right:10px;"></i>Join LibraryMS</h1>
        <p>Create your free account and start exploring our vast collection of knowledge.</p>
        <div class="steps">
            <div class="step"><div class="step-num">1</div><div class="step-text">Fill in your details & choose interests</div></div>
            <div class="step"><div class="step-num">2</div><div class="step-text">Access thousands of books & articles</div></div>
            <div class="step"><div class="step-num">3</div><div class="step-text">Get personalized recommendations</div></div>
        </div>
    </div>
    <div class="auth-right">
        <h2>Create Account</h2>
        <p>Join our library community today</p>
        @if($errors->any())
            <div class="alert">@foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach</div>
        @endif
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="grid-2">
                <div class="form-group">
                    <label>Full Name</label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" name="name" placeholder="John Doe" value="{{ old('name') }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <div class="input-wrap">
                        <i class="fas fa-at"></i>
                        <input type="text" name="username" placeholder="johndoe" value="{{ old('username') }}" required>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="john@example.com" value="{{ old('email') }}" required>
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="Min 8 chars" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password_confirmation" placeholder="Repeat password" required>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Reading Preferences (select genres)</label>
                <div class="genres" id="genres">
                    @foreach(['Fiction','Science','History','Technology','Biography','Philosophy','Mystery','Fantasy','Romance','Self-Help','Business','Art'] as $g)
                        <div class="genre-tag" onclick="toggleGenre(this,'{{ $g }}')">{{ $g }}</div>
                    @endforeach
                </div>
                <input type="hidden" name="preferences" id="preferences-input">
            </div>
            <button type="submit" class="btn-register"><i class="fas fa-user-plus"></i> Create Account</button>
        </form>
        <div class="auth-links">Already have an account? <a href="{{ route('login') }}">Sign in</a></div>
    </div>
</div>
<script>
let selected = [];
function toggleGenre(el, g) {
    el.classList.toggle('selected');
    selected = selected.includes(g) ? selected.filter(x=>x!==g) : [...selected, g];
    document.getElementById('preferences-input').value = JSON.stringify(selected);
}
</script>
</body>
</html>
