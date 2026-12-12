
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Sistem Peminjaman Laboratorium</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #111315;
            color: #f4f0e8;
            font-family: 'Inter', sans-serif;
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .brand {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(177,138,96,.4);
            border-radius: 16px;
            color: #d0aa80;
            font-size: 25px;
            margin-bottom: 16px;
            background: rgba(177,138,96,.08);
        }

        .brand h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 700;
            margin: 0;
        }

        .brand p {
            color: #777b7d;
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 8px;
        }

        .login-card {
            background: #1b1e20;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 16px;
            padding: 34px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }

        .login-heading {
            font-family: 'Cormorant Garamond', serif;
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .login-description {
            color: #8c9091;
            font-size: 12px;
            margin-bottom: 28px;
        }

        .form-label {
            color: #c7c0b5;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-control {
            background: #202426;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 8px;
            color: #f4f0e8;
            font-size: 13px;
            padding: 12px 14px;
        }

        .form-control:focus {
            background: #202426;
            color: #f4f0e8;
            border-color: #b18a60;
            box-shadow: 0 0 0 3px rgba(177,138,96,.12);
        }

        .form-control::placeholder {
            color: #686d6e;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #85898a;
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            margin-top: 22px;
            padding: 12px;
            border: 0;
            border-radius: 8px;
            background: #b18a60;
            color: #171717;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-login:hover {
            background: #d0aa80;
            color: #111;
        }

        .alert {
            font-size: 12px;
            border-radius: 8px;
        }

        .alert-danger {
            background: rgba(199,125,118,.12);
            color: #dc9690;
            border: 1px solid rgba(199,125,118,.25);
        }

        .alert-success {
            background: rgba(131,168,121,.12);
            color: #a4c596;
            border: 1px solid rgba(131,168,121,.25);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 23px;
            color: #85898a;
            font-size: 11px;
            text-decoration: none;
        }

        .back-link:hover {
            color: #d0aa80;
        }

        .login-footer {
            text-align: center;
            color: #666b6c;
            font-size: 10px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 25px 21px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-shield-lock"></i>
        </div>

        <h1>Laboratory Portal</h1>
        <p>Administration Access</p>
    </div>

    <div class="login-card">

        <h2 class="login-heading">Welcome Back.</h2>

        <p class="login-description">
            Masukkan password untuk mengakses panel administrasi.
        </p>

        @if(session('success'))
            <div class="alert alert-success mb-3">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mb-3">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="password" class="form-label">
                    PASSWORD ADMIN
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password admin"
                        autocomplete="current-password"
                        required
                        autofocus
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Tampilkan password"
                    >
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">
                MASUK KE DASHBOARD
                <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>

    </div>

    <a href="{{ route('mahasiswa.beranda') }}" class="back-link">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Halaman Mahasiswa
    </a>

    <div class="login-footer">
        Sistem Informasi Peminjaman Peralatan Laboratorium
    </div>

</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const password = document.getElementById('password');
        const icon = this.querySelector('i');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });
</script>

</body>
</html>
