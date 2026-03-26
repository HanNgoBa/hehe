<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Unified Studio</title>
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
                <h1 class="auth-title">Create your account</h1>
                <p class="auth-subtitle">Join us today and start building your store locator.</p>
            </div>

            <form class="auth-form" action="{{ route('register') }}" method="POST">
                @csrf 

                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="ph ph-user input-icon"></i>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-input @error('name') is-invalid @enderror" placeholder="Enter your Full Name" >
                    </div>
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="ph ph-envelope  input-icon"></i>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-input @error('email') is-invalid @enderror" placeholder="Enter your Email" >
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
                        <input type="password" name="password" class="form-input @error('password') is-invalid @enderror" placeholder="Enter your Password" >
                    </div>
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="auth-sp-list">
                        @foreach ($plans as $plan)
                            <div class="auth-sp-item @error('plan_id') is-invalid @enderror">
                                <label for="plan-{{ $plan->id }}" class="auth-sp-label">
                                    <div class="auth-sp-item__option">
                                        <input type="radio" 
                                            id="plan-{{ $plan->id }}" 
                                            name="plan_id" 
                                            value="{{ $plan->id }}" 
                                            {{ old('plan_id') == $plan->id ? 'checked' : '' }} 
                                            >
                                        <h3 class="auth-sp-item__title">{{ $plan->name }}</h3>
                                    </div>
                                    <span>${{ $plan->price }} / month</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('plan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-block">Set up my store locator</button>
            </form>

            <div class="auth-footer">
                <p>Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
            </div>
        </div>
    </main>
</body>
</html>