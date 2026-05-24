<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>CRM-Admin</title>
      <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
      <link href="{{ asset('backend/css/stylelogin.css') }}" rel="stylesheet">
    </head>
<body>
<div class="left-panel">
  <div class="logo">
    <div class="logo-icon">V</div>
    <span class="logo-name">CRM-Admin</span>
    <span class="logo-badge">Workspace Intelligence</span>
  </div>

  <div class="left-content">
    <h1>Command your operations from one modern control center.</h1>
    <p>Track growth, team activity, and operational risk with a dashboard built for fast decisions.</p>

    <div class="features">
      <div class="feature">
        <div class="feature-icon">📈</div>
        Real-time business insights
      </div>
      <div class="feature">
        <div class="feature-icon">🛡️</div>
        Enterprise-grade account protection
      </div>
      <div class="feature">
        <div class="feature-icon">⚡</div>
        Fast collaboration workflows
      </div>
    </div>
  </div>

  <div></div>
</div>


<div class="right-side">
  <div class="card">
    <h2>Welcome back</h2>
    <p class="card-subtitle">Sign in to continue to your workspace.</p>

    @if(session()->has('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('backend.login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Email address</label>
            <input 
                type="email" 
                name="email"
                value="{{ old('email') }}"
                class="@error('email') is-invalid @enderror"
                placeholder="name@example.com"
            >
            @error('email')
                <span class="invalid-feedback" style="color:red;">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="form-group">
            <div class="form-label-row">
                <label>Password</label>
            </div>
            <div class="password-wrap">
                <input 
                    type="password" 
                    name="password"
                    id="password"
                    class="@error('password') is-invalid @enderror"
                    placeholder="Enter your password">
                <button type="button" class="eye-btn" onclick="togglePwd()">
                </button>
            </div>
            @error('password')
                <span class="invalid-feedback" style="color:red;">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <button type="submit" class="btn-primary">Sign In</button>
    </form>
</div>

  <div class="footer">
    © 2026 <strong>FlexAdmin</strong>. All Rights Reserved.<br>
    <a href="#">Privacy</a> · <a href="#">Terms</a> · <a href="#">Help</a><br>
    Designed by <a href="#">BootstrapMade</a>
  </div>
</div>

<script>
  function togglePwd() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eye-icon');
    if (input.type === 'password') {
      input.type = 'text';
      icon.innerHTML = `<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>`;
    } else {
      input.type = 'password';
      icon.innerHTML = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
    }
  }
</script>
</body>
</html>