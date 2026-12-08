<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Genny Legal Office</title>
    @php
        $loginFavicon = setting('site_favicon') ?: setting('site_logo', '');
        $resolvedLoginFavicon = $loginFavicon ? (str_starts_with($loginFavicon, 'http') ? $loginFavicon : asset($loginFavicon)) : '';
    @endphp
    @if($resolvedLoginFavicon)
        <link rel="icon" href="{{ $resolvedLoginFavicon }}">
        <link rel="shortcut icon" href="{{ $resolvedLoginFavicon }}">
    @endif
    <!-- Google Fonts & AdminLTE 4 / Bootstrap 5 -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Cinzel:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #092614 0%, #14532D 50%, #061c0e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            border: 1px solid rgba(197, 160, 89, 0.3);
            background: #ffffff;
            width: 100%;
            max-width: 440px;
        }
        .login-header {
            background-color: #0f3d20;
            padding: 2.25rem 2rem 1.75rem;
            text-align: center;
            border-bottom: 3px solid #C5A059;
            color: #ffffff;
        }
        .brand-icon {
            width: 54px;
            height: 54px;
            background: linear-gradient(135deg, #15803D, #14532D);
            border: 2px solid #C5A059;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.75rem;
        }
        .btn-glo {
            background-color: #14532D;
            border-color: #14532D;
            color: #ffffff;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .btn-glo:hover {
            background-color: #15803D;
            border-color: #15803D;
            color: #ffffff;
        }
    </style>
</head>
<body>

<div class="login-card m-3">
    @php
        $loginRawLogo = setting('site_logo', '');
        $loginLogoUrl = $loginRawLogo ? (str_starts_with($loginRawLogo, 'http') ? $loginRawLogo : asset($loginRawLogo)) : '';
        $loginBrandName = setting('site_name', 'GENNY LEGAL OFFICE');
    @endphp
    <div class="login-header">
        @if($loginLogoUrl)
            <div class="mb-2">
                <img src="{{ $loginLogoUrl }}" alt="{{ $loginBrandName }}" style="height: 64px; width: auto; max-width: 140px; object-fit: contain; background: transparent; filter: drop-shadow(0 3px 8px rgba(0,0,0,0.45));">
            </div>
        @else
            <div class="brand-icon">
                <i class="fa-solid fa-scale-balanced fs-3 text-warning"></i>
            </div>
        @endif
        <h3 class="mb-0 text-white" style="font-family: 'Cinzel', serif; letter-spacing: 0.05em;">{{ strtoupper($loginBrandName) }}</h3>
        <p class="small text-white-50 mb-0" style="letter-spacing: 0.1em;">ADMINISTRATION MANAGEMENT PANEL</p>
    </div>

    <div class="p-4 p-md-5">
        @if(session('error'))
            <div class="alert alert-danger py-2 px-3 small mb-3">
                <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success py-2 px-3 small mb-3">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label small fw-semibold text-dark">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control" required placeholder="admin@gennylegal.com" value="{{ old('email', 'admin@gennylegal.com') }}">
                </div>
                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-dark">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control" required placeholder="Password" value="password">
                </div>
                @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                    <label class="form-check-label small text-muted" for="remember">
                        Remember session
                    </label>
                </div>
                <a href="{{ route('public.home') }}" class="small text-decoration-none text-success">
                    <i class="bi bi-arrow-left"></i> Public Site
                </a>
            </div>

            <button type="submit" class="btn btn-glo w-100 shadow-sm d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Sign In to AdminLTE 4 Panel</span>
            </button>
        </form>

        <div class="mt-4 pt-3 border-top text-center text-muted small">
            <div><strong>Default Credentials:</strong></div>
            <code>admin@gennylegal.com</code> &bull; <code>password</code>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
