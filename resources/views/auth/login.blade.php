<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pengaduan Sarana Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a56db 0%, #1e3a5f 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            width: 100%; max-width: 400px;
            background: #fff; border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25); overflow: hidden;
        }
        .login-header {
            background: #1a56db; color: #fff;
            padding: 2rem; text-align: center;
        }
        .login-header h4 { font-weight: 700; margin: 0; }
        .login-header p { opacity: .8; margin: .25rem 0 0; font-size: .9rem; }
        .login-body { padding: 2rem; }
        .role-tabs .nav-link {
            color: #64748b; font-weight: 500; border-radius: 8px;
            padding: .5rem 1.5rem;
        }
        .role-tabs .nav-link.active {
            background: #1a56db; color: #fff;
        }
        .form-control:focus { border-color: #1a56db; box-shadow: 0 0 0 .2rem rgba(26,86,219,.2); }
        .btn-login {
            background: #1a56db; border: none; color: #fff;
            width: 100%; padding: .75rem; border-radius: 8px;
            font-weight: 600; font-size: 1rem; transition: background .2s;
        }
        .btn-login:hover { background: #1e429f; color: #fff; }
        .input-group-text { background: #f8fafc; border-right: none; }
        .form-control { border-left: none; }
        .form-control:focus { border-left: none; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <i class="bi bi-megaphone-fill fs-1 mb-2 d-block"></i>
            <h4>Pengaduan Sarana Sekolah</h4>
            <p>Silakan login untuk melanjutkan</p>
        </div>
        <div class="login-body">
            @if($errors->has('login'))
                <div class="alert alert-danger py-2">
                    <i class="bi bi-exclamation-triangle me-1"></i>{{ $errors->first('login') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                {{-- Role Tabs --}}
                <div class="mb-4">
                    <ul class="nav nav-pills role-tabs justify-content-center bg-light rounded p-1">
                        <li class="nav-item">
                            <a class="nav-link {{ old('role','admin') === 'admin' ? 'active' : '' }}"
                               href="#" onclick="setRole('admin')">
                                <i class="bi bi-shield-lock me-1"></i>Admin
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ old('role') === 'siswa' ? 'active' : '' }}"
                               href="#" onclick="setRole('siswa')">
                                <i class="bi bi-person me-1"></i>Siswa
                            </a>
                        </li>
                    </ul>
                    <input type="hidden" name="role" id="roleInput" value="{{ old('role','admin') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" id="usernameLabel">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control"
                               placeholder="Masukkan username / NIS"
                               value="{{ old('username') }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control"
                               placeholder="Masukkan password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setRole(role) {
            document.getElementById('roleInput').value = role;
            document.querySelectorAll('.role-tabs .nav-link').forEach(el => el.classList.remove('active'));
            event.target.closest('.nav-link').classList.add('active');
            document.getElementById('usernameLabel').textContent = role === 'siswa' ? 'NIS' : 'Username';
        }
        // Set label on load
        const role = document.getElementById('roleInput').value;
        if (role === 'siswa') document.getElementById('usernameLabel').textContent = 'NIS';
    </script>
</body>
</html>
