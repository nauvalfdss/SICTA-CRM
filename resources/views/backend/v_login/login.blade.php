<!DOCTYPE html>
<html lang="id">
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
    <span class="logo-badge">Kecerdasan Ruang Kerja</span>
  </div>

  <div class="left-content">
    <h1>Kendalikan operasional Anda dari satu pusat kontrol modern.</h1>
    <p>Pantau pertumbuhan, aktivitas tim, dan risiko operasional dengan dasbor yang dirancang untuk pengambilan keputusan cepat.</p>

    <div class="features">
      <div class="feature">
        <div class="feature-icon">📈</div>
        Wawasan bisnis secara real-time
      </div>
      <div class="feature">
        <div class="feature-icon">🛡️</div>
        Perlindungan akun tingkat enterprise
      </div>
      <div class="feature">
        <div class="feature-icon">⚡</div>
        Alur kolaborasi yang cepat
      </div>
    </div>
  </div>

  <div></div>
</div>


<div class="right-side">
  <div class="card">
    <h2>Selamat datang kembali</h2>
    <p class="card-subtitle">Masuk untuk melanjutkan ke ruang kerja Anda.</p>

    @if(session()->has('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('backend.login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Alamat Email</label>
            <input 
                type="email" 
                name="email"
                value="{{ old('email') }}"
                class="@error('email') is-invalid @enderror"
                placeholder="nama@contoh.com"
            >
            @error('email')
                <span class="invalid-feedback" style="color:red;">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="form-group">
            <div class="form-label-row">
                <label>Kata Sandi</label>
            </div>
            <div class="password-wrap">
                <input 
                    type="password" 
                    name="password"
                    id="password"
                    class="@error('password') is-invalid @enderror"
                    placeholder="Masukkan kata sandi Anda">
                <button type="button" class="eye-btn" onclick="togglePwd()">
                </button>
            </div>
            @error('password')
                <span class="invalid-feedback" style="color:red;">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <button type="submit" class="btn-primary">Masuk</button>
    </form>
  </div>

  <div class="footer">
    © 2026 <strong>Vals</strong>. Seluruh Hak Cipta Dilindungi.<br>
    <a href="#">Privasi</a> · <a href="#">Ketentuan</a> · <a href="#">Bantuan</a><br>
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