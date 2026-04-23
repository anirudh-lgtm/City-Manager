<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CityAdmin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Fraunces:opsz,wght@9..144,300;9..144,600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --saffron: #FF6B00;
            --green:   #138808;
            --navy:    #0D1B2A;
            --navy-mid:#162232;
            --navy-soft:#1E2E40;
            --text:    #E8EDF2;
            --text-muted:#8A9BB0;
            --border:  rgba(255,255,255,0.08);
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--navy);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Background decoration */
        body::before {
            content: '';
            position: fixed;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(255,107,0,0.08) 0%, transparent 70%);
            top: -200px; right: -200px;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(19,136,8,0.06) 0%, transparent 70%);
            bottom: -200px; left: -100px;
            pointer-events: none;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            position: relative; z-index: 1;
        }

        .login-brand {
            text-align: center;
            margin-bottom: 32px;
        }
        .brand-flag { font-size: 48px; line-height: 1; margin-bottom: 12px; display: block; }
        .brand-name {
            font-family: 'Fraunces', serif;
            font-size: 28px;
            font-weight: 600;
            background: linear-gradient(135deg, var(--saffron), #FFD580);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .brand-tagline { font-size: 13px; color: var(--text-muted); margin-top: 6px; }

        .login-card {
            background: var(--navy-mid);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.4);
        }

        .login-title { font-size: 18px; font-weight: 600; margin-bottom: 6px; }
        .login-sub { font-size: 13px; color: var(--text-muted); margin-bottom: 28px; }

        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 7px;
        }
        .form-control {
            width: 100%;
            padding: 11px 14px;
            background: var(--navy);
            border: 1px solid var(--border);
            border-radius: 9px;
            color: var(--text);
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color .18s, box-shadow .18s;
        }
        .form-control:focus {
            border-color: var(--saffron);
            box-shadow: 0 0 0 3px rgba(255,107,0,0.12);
        }
        .form-control::placeholder { color: var(--text-muted); }
        .form-error { color: #f87171; font-size: 12px; margin-top: 5px; display: block; }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }
        .remember-row input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: var(--saffron);
            cursor: pointer;
        }
        .remember-row label { font-size: 13px; color: var(--text-muted); cursor: pointer; }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: var(--saffron);
            color: #fff;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all .18s;
        }
        .btn-login:hover { background: #FF8C3A; transform: translateY(-1px); box-shadow: 0 8px 20px rgba(255,107,0,0.3); }
        .btn-login:active { transform: translateY(0); }

        .alert-error {
            background: rgba(231,76,60,0.1);
            border: 1px solid rgba(231,76,60,0.3);
            color: #f87171;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }
        .alert-success {
            background: rgba(19,136,8,0.1);
            border: 1px solid rgba(19,136,8,0.3);
            color: #4ade80;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .demo-hint {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: var(--text-muted);
            padding: 12px;
            background: rgba(255,255,255,0.02);
            border-radius: 8px;
            border: 1px dashed var(--border);
        }
        .demo-hint code { color: var(--saffron); font-size: 12px; }

        /* Tricolor bottom bar */
        .tricolor {
            height: 4px;
            background: linear-gradient(to right, var(--saffron) 33.3%, #fff 33.3% 66.6%, var(--green) 66.6%);
            border-radius: 0 0 16px 16px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-brand">
            <span class="brand-flag">🇮🇳</span>
            <div class="brand-name">CityAdmin</div>
            <div class="brand-tagline">India City Management System</div>
        </div>

        <div class="login-card">
            <h1 class="login-title">Welcome back</h1>
            <p class="login-sub">Sign in to your account to continue</p>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="admin@example.com"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="••••••••"
                        required
                    >
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn-login">Sign In →</button>
            </form>

            <div class="tricolor"></div>
        </div>

        <div class="demo-hint">
            Demo credentials: <code>admin@example.com</code> / <code>password123</code>
        </div>
    </div>
</body>
</html>
