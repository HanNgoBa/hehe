<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Unified Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    @vite(['resources/css/auth.css'])
</head>
<body class="auth-page">
    <main class="auth-layout">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo-box auth-logo">
                    <div class="logo-icon">
                        <i class="ph-fill ph-squares-four"></i>
                    </div>
                    <span class="logo-text">Unified Studio</span>
                </div>
                <h1 class="auth-title">Welcome back</h1>
                <p class="auth-subtitle">Please enter your details to sign in.</p>
            </div>

            @if ($errors->has('login'))
                <div class="alert alert-danger">
                    {{ $errors->first('login') }}
                </div>
            @endif

            <form class="auth-form" action="{{ route('login') }}" method="POST">
                @csrf 

                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="ph ph-envelope  input-icon"></i>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror" placeholder="Enter your Email">
                    </div>
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="ph ph-lock-key input-icon"></i>
                        <input type="password" name="password" class="form-input @error('password') is-invalid @enderror" placeholder="Enter your Password">
                    </div>
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-options">
                    <label class="custom-checkbox">
                        <input type="checkbox" name="remember">
                        <span class="checkmark"></span>
                        <span class="checkbox-text">Remember Me</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </form>

            <div class="auth-footer">
                <p>Don't have an account? <a href="{{ route('register') }}">Sign up</a></p>
            </div>
        </div>
    </main>
</body>
</html>
